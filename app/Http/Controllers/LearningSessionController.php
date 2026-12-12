<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Question;
use App\Models\LearningSession;
use App\Services\QuestionBankService;
use App\Services\AdaptiveLearningService;
use App\Services\QuestionProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LearningSessionController extends Controller
{
    private const STATE_KEY = 'learning_state';

    public function __construct(
        private QuestionBankService $bank,
        private AdaptiveLearningService $adaptive,
        private QuestionProgressService $progress
    ) {}

    // Mengambil daftar topik pembelajaran
    public function topics()
    {
        return response()->json([
            'success' => true,
            'topics' => $this->bank->getTopics(),
        ]);
    }

    // Mengambil ringkasan perkembangan pengguna
    public function reviewSummary(Request $request)
    {
        return response()->json([
            'success' => true,
            'progress' => $this->progress->getSummary(
                $request->user()->id
            ),
        ]);
    }

    // Memulai sesi latihan adaptif
    public function start(Request $request)
    {
        $validated = $request->validate([
            'topic' => ['required', 'string', 'exists:topics,slug'],
        ]);

        $topic = Topic::where(
            'slug',
            $validated['topic']
        )->firstOrFail();

        $candidates = $this->adaptive
            ->getPracticeCandidates($topic->id);

        abort_if(
            $candidates->isEmpty(),
            422,
            'Soal belum tersedia.'
        );

        $oldState = $request->session()->get(self::STATE_KEY);

        abort_if(
            $oldState
                && $oldState['user_id'] === $request->user()->id
                && LearningSession::whereKey($oldState['session_id'])
                    ->where('user_id', $request->user()->id)
                    ->whereNull('completed_at')
                    ->exists(),
            409,
            'Selesaikan sesi latihan sebelumnya.'
        );

        $total = min(
            AdaptiveLearningService::PRACTICE_LIMIT,
            $candidates->count()
        );

        $question = $this->adaptive->selectNextQuestion(
            $request->user()->id,
            $candidates,
            [],
            AdaptiveLearningService::INITIAL_DIFFICULTY
        );

        $session = LearningSession::create([
            'user_id' => $request->user()->id,
            'topic_id' => $topic->id,
            'session_type' => 'latihan',
            'total_questions' => $total,
            'correct_answers' => 0,
            'wrong_answers' => 0,
            'score' => 0,
            'xp_earned' => 0,
            'started_at' => now(),
        ]);

        $state = [
            'session_id' => $session->id,
            'user_id' => $request->user()->id,
            'topic_id' => $topic->id,
            'candidate_ids' => $candidates->pluck('id')->all(),
            'current_question_id' => $question->id,
            'used_question_ids' => [],
            'target' => AdaptiveLearningService::INITIAL_DIFFICULTY,
            'total' => $total,
            'index' => 0,
            'lives' => 3,
            'retried' => false,
            'excluded_index' => null,
            'pending_answer' => null,
            'question_started_at' => now()->timestamp,
        ];

        $request->session()->put(
            self::STATE_KEY,
            $state
        );

        return response()->json(
            $this->questionResponse($state),
            201
        );
    }

    // Memulai sesi latihan pengulangan
    public function startReview(Request $request)
    {
        $validated = $request->validate([
            'topic' => [
                'nullable',
                'string',
                'exists:topics,slug',
            ],
        ]);

        $userId = $request->user()->id;

        $topic = null;

        if (!empty($validated['topic'])) {
            $topic = Topic::where(
                'slug',
                $validated['topic']
            )->firstOrFail();
        }

        $oldState = $request->session()->get(
            self::STATE_KEY
        );

        abort_if(
            $oldState
                && $oldState['user_id'] === $userId
                && LearningSession::whereKey(
                    $oldState['session_id']
                )
                    ->where('user_id', $userId)
                    ->whereNull('completed_at')
                    ->exists(),
            409,
            'Selesaikan sesi pembelajaran sebelumnya.'
        );

        $candidates = $this->adaptive
            ->getReviewCandidates(
                $userId,
                $topic?->id
            );

        abort_if(
            $candidates->isEmpty(),
            422,
            'Tidak ada soal yang perlu diulang.'
        );

        $total = min(
            AdaptiveLearningService::REVIEW_LIMIT,
            $candidates->count()
        );

        $question = $this->adaptive
            ->selectNextQuestion(
                $userId,
                $candidates,
                [],
                AdaptiveLearningService::INITIAL_DIFFICULTY
            );

        $session = LearningSession::create([
            'user_id' => $userId,
            'topic_id' => $topic?->id,
            'session_type' => 'review',
            'total_questions' => $total,
            'correct_answers' => 0,
            'wrong_answers' => 0,
            'score' => 0,
            'xp_earned' => 0,
            'started_at' => now(),
        ]);

        $state = [
            'session_id' => $session->id,
            'user_id' => $userId,
            'topic_id' => $topic?->id,
            'candidate_ids' => $candidates
                ->pluck('id')
                ->all(),
            'current_question_id' => $question->id,
            'used_question_ids' => [],
            'target' => AdaptiveLearningService::INITIAL_DIFFICULTY,
            'total' => $total,
            'index' => 0,
            'lives' => 3,
            'retried' => false,
            'excluded_index' => null,
            'pending_answer' => null,
            'question_started_at' => now()->timestamp,
        ];

        $request->session()->put(
            self::STATE_KEY,
            $state
        );

        return response()->json([
            ...$this->questionResponse($state),
            'session_type' => 'review',
        ], 201);
    }

    // Mengambil soal yang sedang aktif
    public function current(Request $request)
    {
        [$state, $session] = $this->getActiveSession(
            $request
        );

        return response()->json(
            $this->questionResponse($state)
        );
    }

    // Memvalidasi jawaban pengguna
    public function answer(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer'],
            'qid' => ['required', 'string'],
            'selected_index' => ['required', 'integer', 'min:0'],
        ]);

        [$state, $session] = $this->getActiveSession(
            $request
        );

        $this->validateSessionId(
            $session,
            $validated['session_id']
        );

        abort_if(
            $state['pending_answer'] !== null,
            409,
            'Jawaban sudah dikirim.'
        );

        $question = Question::with('topic')
            ->findOrFail($state['current_question_id']);

        abort_if(
            $question->question_code !== $validated['qid'],
            422,
            'Soal tidak sesuai dengan sesi aktif.'
        );

        $selected = (int) $validated['selected_index'];

        abort_unless(
            array_key_exists($selected, $question->options),
            422,
            'Pilihan jawaban tidak valid.'
        );

        abort_if(
            $state['excluded_index'] === $selected,
            422,
            'Pilihan ini sudah dinyatakan salah.'
        );

        $correct = $this->bank->checkAnswer(
            $question,
            $selected
        );

        // Mencatat mastery, review, dan percobaan jawaban
        $this->progress->recordAnswer(
            $request->user()->id,
            $question,
            $correct
        );

        // Menghitung XP berdasarkan tingkat kesulitan
        $xp = $this->adaptive->calculateXP(
            $question->difficulty,
            $correct
        );

        // XP dikurangi 50% jika menggunakan skill Nyawa
        if ($state['retried'] && $correct) {
            $xp = (int) ceil($xp / 2);
        }

        // Menyesuaikan tingkat kesulitan
        $state['target'] = $this->adaptive
            ->nextDifficulty(
                $state['target'],
                $correct
            );

        $state['pending_answer'] = [
            'selected_index' => $selected,
            'is_correct' => $correct,
            'xp' => $xp,
            'response_time_seconds' => max(
                0,
                now()->timestamp
                    - $state['question_started_at']
            ),
        ];

        $request->session()->put(
            self::STATE_KEY,
            $state
        );

        return response()->json([
            'success' => true,
            'session_id' => $session->id,
            'is_correct' => $correct,
            'xp' => $xp,
            'target' => $state['target'],
            'lives' => $state['lives'],
            'can_retry' => $this->canRetry($state),
            'correct_index' => $this->canRetry($state)
                ? null
                : $question->correct_index,
            'explanation' => $this->canRetry($state)
                ? null
                : $question->explanation,
        ]);
    }

    // Menggunakan skill Nyawa
    public function retry(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer'],
        ]);

        [$state, $session] = $this->getActiveSession(
            $request
        );

        $this->validateSessionId(
            $session,
            $validated['session_id']
        );

        abort_unless(
            $this->canRetry($state),
            422,
            'Skill Nyawa tidak dapat digunakan.'
        );

        $state['lives']--;

        $state['retried'] = true;

        $state['excluded_index'] =
            $state['pending_answer']['selected_index'];

        $state['pending_answer'] = null;

        $request->session()->put(
            self::STATE_KEY,
            $state
        );

        return response()->json(
            $this->questionResponse($state)
        );
    }

    // Menyimpan jawaban dan melanjutkan soal
    public function next(Request $request)
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer'],
            'qid' => ['required', 'string'],
        ]);

        [$state, $session] = $this->getActiveSession(
            $request
        );

        $this->validateSessionId(
            $session,
            $validated['session_id']
        );

        abort_if(
            $state['pending_answer'] === null,
            422,
            'Jawab soal terlebih dahulu.'
        );

        $question = Question::with('topic')
            ->findOrFail($state['current_question_id']);

        abort_if(
            $question->question_code !== $validated['qid'],
            422,
            'Soal tidak sesuai dengan sesi aktif.'
        );

        $pending = $state['pending_answer'];

        $state['used_question_ids'][] = $question->id;

        $state['index']++;

        $finished = $state['index'] >= $state['total'];

        $nextQuestion = null;

        // Memilih soal berikutnya secara adaptif
        if (!$finished) {
            $candidates = Question::with('topic')
                ->whereIn('id', $state['candidate_ids'])
                ->get();

            $nextQuestion = $this->adaptive
                ->selectNextQuestion(
                    $request->user()->id,
                    $candidates,
                    $state['used_question_ids'],
                    $state['target']
                );

            abort_if(
                $nextQuestion === null,
                409,
                'Soal berikutnya tidak tersedia.'
            );
        }

        // Menyimpan jawaban final ke database SQLite
        DB::transaction(function () use (
            $session,
            $question,
            $pending,
            $finished
        ) {
            abort_if(
                $session->answers()
                    ->where('question_id', $question->id)
                    ->exists(),
                409,
                'Jawaban sudah tercatat.'
            );

            $session->answers()->create([
                'question_id' => $question->id,
                'selected_index' => $pending['selected_index'],
                'is_correct' => $pending['is_correct'],
                'difficulty' => $question->difficulty,
                'response_time_seconds' =>
                    $pending['response_time_seconds'],
            ]);

            if ($pending['is_correct']) {
                $session->correct_answers++;
            } else {
                $session->wrong_answers++;
            }

            $session->xp_earned += $pending['xp'];

            // Menghitung hasil akhir sesi
            if ($finished) {
                $session->score = (int) round(
                    $session->correct_answers
                        / $session->total_questions * 100
                );

                $session->duration_seconds = max(
                    0,
                    now()->timestamp
                        - $session->started_at->timestamp
                );

                $session->completed_at = now();
            }

            $session->save();
        });

        $feedback = [
            'correct_index' => $question->correct_index,
            'explanation' => $question->explanation,
            'is_correct' => $pending['is_correct'],
            'xp' => $pending['xp'],
        ];

        // Mengembalikan hasil jika sesi selesai
        if ($finished) {
            $request->session()->forget(
                self::STATE_KEY
            );

            return response()->json([
                'success' => true,
                'finished' => true,
                'previous_feedback' => $feedback,
                'result' => [
                    'session_id' => $session->id,
                    'total' => $session->total_questions,
                    'correct' => $session->correct_answers,
                    'wrong' => $session->wrong_answers,
                    'score' => $session->score,
                    'xp' => $session->xp_earned,
                    'duration_seconds' =>
                        $session->duration_seconds,
                ],
            ]);
        }

        // Mengatur status soal berikutnya
        $state['current_question_id'] = $nextQuestion->id;

        $state['retried'] = false;

        $state['excluded_index'] = null;

        $state['pending_answer'] = null;

        $state['question_started_at'] = now()->timestamp;

        $request->session()->put(
            self::STATE_KEY,
            $state
        );

        return response()->json([
            ...$this->questionResponse($state),
            'previous_feedback' => $feedback,
        ]);
    }

    // Memeriksa sesi aktif dan kepemilikan sesi
    private function getActiveSession(
        Request $request
    ): array {
        $state = $request->session()->get(
            self::STATE_KEY
        );

        abort_if(
            !$state,
            404,
            'Tidak ada sesi pembelajaran aktif.'
        );

        abort_unless(
            $state['user_id'] === $request->user()->id,
            403,
            'Sesi bukan milik pengguna ini.'
        );

        $session = LearningSession::query()
            ->whereKey($state['session_id'])
            ->where('user_id', $request->user()->id)
            ->whereNull('completed_at')
            ->firstOrFail();

        return [$state, $session];
    }

    // Memvalidasi ID sesi
    private function validateSessionId(
        LearningSession $session,
        int $sessionId
    ): void {
        abort_unless(
            $session->id === $sessionId,
            403,
            'ID sesi tidak sesuai.'
        );
    }

    // Memeriksa ketersediaan skill Nyawa
    private function canRetry(array $state): bool
    {
        return $state['pending_answer'] !== null
            && !$state['pending_answer']['is_correct']
            && !$state['retried']
            && $state['lives'] > 0;
    }

    // Mengatur respons soal tanpa membocorkan kunci jawaban
    private function questionResponse(
        array $state
    ): array {
        $question = Question::with('topic')
            ->findOrFail($state['current_question_id']);

        $pending = $state['pending_answer'];

        $feedback = null;

        if ($pending !== null) {
            $feedback = [
                'is_correct' => $pending['is_correct'],
                'selected_index' => $pending['selected_index'],
                'xp' => $pending['xp'],
                'correct_index' => $this->canRetry($state)
                    ? null
                    : $question->correct_index,
                'explanation' => $this->canRetry($state)
                    ? null
                    : $question->explanation,
            ];
        }

        return [
            'success' => true,
            'finished' => false,
            'session_id' => $state['session_id'],
            'number' => $state['index'] + 1,
            'total' => $state['total'],
            'target' => $state['target'],
            'lives' => $state['lives'],
            'retried' => $state['retried'],
            'excluded_index' => $state['excluded_index'],
            'answered' => $pending !== null,
            'can_retry' => $this->canRetry($state),
            'feedback' => $feedback,
            'question' => $this->bank
                ->publicQuestion($question),
        ];
    }
}
