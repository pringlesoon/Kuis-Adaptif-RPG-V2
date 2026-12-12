<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Question;
use App\Models\LearningSession;
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RpgSeeder::class);

        $this->user = User::factory()->create();
    }

    private function startExam(): array
    {
        return $this->actingAs($this->user)
            ->postJson('/learning/exam/start')
            ->assertCreated()
            ->json();
    }

    private function getQuestion(
        string $qid
    ): Question {
        return Question::where(
            'question_code',
            $qid
        )->firstOrFail();
    }

    private function answerQuestion(
        array $exam,
        string $qid,
        bool $correct = true
    ) {
        $question = $this->getQuestion($qid);

        $selected = $correct
            ? $question->correct_index
            : (
                $question->correct_index + 1
            ) % count($question->options);

        return $this->postJson(
            '/learning/exam/answer',
            [
                'session_id' =>
                    $exam['session_id'],
                'qid' => $qid,
                'selected_index' => $selected,
            ]
        );
    }

    public function test_guest_cannot_start_exam(): void
    {
        $this->postJson('/learning/exam/start')
            ->assertUnauthorized();
    }

    public function test_user_can_start_exam(): void
    {
        $exam = $this->startExam();

        $this->assertEquals(
            'ujian',
            $exam['session_type']
        );

        $this->assertEquals(
            10,
            $exam['total']
        );

        $this->assertEquals(
            600,
            $exam['duration_seconds']
        );

        $this->assertDatabaseHas(
            'learning_sessions',
            [
                'id' => $exam['session_id'],
                'user_id' => $this->user->id,
                'session_type' => 'ujian',
                'total_questions' => 10,
            ]
        );
    }

    public function test_exam_questions_are_unique(): void
    {
        $exam = $this->startExam();

        $qids = collect($exam['questions'])
            ->pluck('qid');

        $this->assertCount(
            10,
            $qids->unique()
        );
    }

    public function test_exam_hides_correct_answers(): void
    {
        $exam = $this->startExam();

        foreach ($exam['questions'] as $question) {
            $this->assertArrayNotHasKey(
                'correct_index',
                $question
            );

            $this->assertArrayNotHasKey(
                'explanation',
                $question
            );

            $this->assertArrayNotHasKey(
                'hint',
                $question
            );
        }
    }

    public function test_current_exam_can_be_restored(): void
    {
        $exam = $this->startExam();

        $this->getJson('/learning/exam/current')
            ->assertOk()
            ->assertJsonPath(
                'session_id',
                $exam['session_id']
            )
            ->assertJsonCount(
                10,
                'questions'
            );
    }

    public function test_user_can_answer_exam_question(): void
    {
        $exam = $this->startExam();

        $response = $this->answerQuestion(
            $exam,
            $exam['questions'][0]['qid']
        )->assertOk()
            ->assertJsonPath('answered', 1);

        $this->assertArrayNotHasKey(
            'is_correct',
            $response->json()
        );

        $this->assertArrayNotHasKey(
            'correct_index',
            $response->json()
        );
    }

    public function test_user_can_change_answer(): void
    {
        $exam = $this->startExam();

        $qid = $exam['questions'][0]['qid'];

        $question = $this->getQuestion($qid);

        $this->answerQuestion(
            $exam,
            $qid,
            false
        )->assertOk();

        $this->answerQuestion(
            $exam,
            $qid,
            true
        )->assertOk()
            ->assertJsonPath(
                'selected_index',
                $question->correct_index
            )
            ->assertJsonPath('answered', 1);

        $this->getJson('/learning/exam/current')
            ->assertOk()
            ->assertJsonPath(
                'questions.0.selected_index',
                $question->correct_index
            );
    }

    public function test_user_can_clear_answer(): void
    {
        $exam = $this->startExam();

        $qid = $exam['questions'][0]['qid'];

        $this->answerQuestion(
            $exam,
            $qid
        )->assertOk();

        $this->postJson(
            '/learning/exam/answer',
            [
                'session_id' =>
                    $exam['session_id'],
                'qid' => $qid,
                'selected_index' => null,
            ]
        )->assertOk()
            ->assertJsonPath('answered', 0);
    }

    public function test_invalid_option_is_rejected(): void
    {
        $exam = $this->startExam();

        $this->postJson(
            '/learning/exam/answer',
            [
                'session_id' =>
                    $exam['session_id'],
                'qid' =>
                    $exam['questions'][0]['qid'],
                'selected_index' => 999,
            ]
        )->assertUnprocessable();
    }

    public function test_question_outside_exam_is_rejected(): void
    {
        $exam = $this->startExam();

        $qids = collect($exam['questions'])
            ->pluck('qid')
            ->all();

        $question = Question::whereNotIn(
            'question_code',
            $qids
        )->firstOrFail();

        $this->postJson(
            '/learning/exam/answer',
            [
                'session_id' =>
                    $exam['session_id'],
                'qid' =>
                    $question->question_code,
                'selected_index' => 0,
            ]
        )->assertUnprocessable();
    }

    public function test_wrong_session_id_is_rejected(): void
    {
        $exam = $this->startExam();

        $this->postJson(
            '/learning/exam/answer',
            [
                'session_id' =>
                    $exam['session_id'] + 999,
                'qid' =>
                    $exam['questions'][0]['qid'],
                'selected_index' => 0,
            ]
        )->assertForbidden();
    }

    public function test_user_can_flag_question(): void
    {
        $exam = $this->startExam();

        $this->postJson(
            '/learning/exam/flag',
            [
                'session_id' =>
                    $exam['session_id'],
                'qid' =>
                    $exam['questions'][0]['qid'],
                'flagged' => true,
            ]
        )->assertOk()
            ->assertJsonPath('flagged', true);

        $this->getJson('/learning/exam/current')
            ->assertOk()
            ->assertJsonPath(
                'questions.0.flagged',
                true
            );
    }

    public function test_user_can_remove_flag(): void
    {
        $exam = $this->startExam();

        $data = [
            'session_id' => $exam['session_id'],
            'qid' => $exam['questions'][0]['qid'],
            'flagged' => true,
        ];

        $this->postJson(
            '/learning/exam/flag',
            $data
        )->assertOk();

        $data['flagged'] = false;

        $this->postJson(
            '/learning/exam/flag',
            $data
        )->assertOk()
            ->assertJsonPath('flagged', false);
    }

    public function test_exam_with_seven_correct_answers_passes(): void
    {
        $exam = $this->startExam();

        foreach (
            $exam['questions'] as $index => $question
        ) {
            $this->answerQuestion(
                $exam,
                $question['qid'],
                $index < 7
            )->assertOk();
        }

        $this->postJson(
            '/learning/exam/submit',
            [
                'session_id' =>
                    $exam['session_id'],
            ]
        )->assertOk()
            ->assertJsonPath('finished', true)
            ->assertJsonPath('result.correct', 7)
            ->assertJsonPath('result.wrong', 3)
            ->assertJsonPath('result.score', 70)
            ->assertJsonPath('result.xp', 70)
            ->assertJsonPath('result.passed', true);

        $this->assertDatabaseHas(
            'learning_sessions',
            [
                'id' => $exam['session_id'],
                'score' => 70,
                'passed' => true,
                'xp_earned' => 70,
            ]
        );
    }

    public function test_exam_with_six_correct_answers_fails(): void
    {
        $exam = $this->startExam();

        foreach (
            $exam['questions'] as $index => $question
        ) {
            $this->answerQuestion(
                $exam,
                $question['qid'],
                $index < 6
            )->assertOk();
        }

        $this->postJson(
            '/learning/exam/submit',
            [
                'session_id' =>
                    $exam['session_id'],
            ]
        )->assertOk()
            ->assertJsonPath('result.score', 60)
            ->assertJsonPath('result.passed', false);
    }

    public function test_unanswered_questions_are_wrong(): void
    {
        $exam = $this->startExam();

        $this->postJson(
            '/learning/exam/submit',
            [
                'session_id' =>
                    $exam['session_id'],
            ]
        )->assertOk()
            ->assertJsonPath('result.correct', 0)
            ->assertJsonPath('result.wrong', 10)
            ->assertJsonPath('result.unanswered', 10)
            ->assertJsonPath('result.score', 0)
            ->assertJsonPath('result.xp', 0);
    }

    public function test_exam_updates_question_progress(): void
    {
        $exam = $this->startExam();

        $qid = $exam['questions'][0]['qid'];

        $question = $this->getQuestion($qid);

        $this->answerQuestion(
            $exam,
            $qid,
            true
        )->assertOk();

        $this->postJson(
            '/learning/exam/submit',
            [
                'session_id' =>
                    $exam['session_id'],
            ]
        )->assertOk();

        $this->assertDatabaseHas(
            'question_progress',
            [
                'user_id' => $this->user->id,
                'question_id' => $question->id,
                'mastered' => true,
                'due' => false,
            ]
        );

        $this->assertDatabaseCount(
            'learning_answers',
            10
        );

        $this->assertDatabaseCount(
            'question_progress',
            10
        );
    }

    public function test_exam_finishes_when_time_expires(): void
    {
        $exam = $this->startExam();

        $this->travel(601)->seconds();

        $this->getJson('/learning/exam/current')
            ->assertOk()
            ->assertJsonPath('finished', true)
            ->assertJsonPath('expired', true)
            ->assertJsonPath(
                'result.duration_seconds',
                600
            );

        $session = LearningSession::findOrFail(
            $exam['session_id']
        );

        $this->assertNotNull(
            $session->completed_at
        );

        $this->travelBack();
    }

    public function test_answer_after_deadline_is_not_accepted(): void
    {
        $exam = $this->startExam();

        $this->travel(601)->seconds();

        $this->answerQuestion(
            $exam,
            $exam['questions'][0]['qid'],
            true
        )->assertOk()
            ->assertJsonPath('finished', true)
            ->assertJsonPath('expired', true)
            ->assertJsonPath('result.correct', 0)
            ->assertJsonPath('result.unanswered', 10);

        $this->travelBack();
    }

    public function test_completed_exam_cannot_be_submitted_again(): void
    {
        $exam = $this->startExam();

        $data = [
            'session_id' => $exam['session_id'],
        ];

        $this->postJson(
            '/learning/exam/submit',
            $data
        )->assertOk();

        $this->postJson(
            '/learning/exam/submit',
            $data
        )->assertNotFound();

        $this->assertDatabaseCount(
            'learning_answers',
            10
        );
    }

    public function test_another_active_exam_is_rejected(): void
    {
        $this->startExam();

        $this->postJson('/learning/exam/start')
            ->assertConflict();
    }

    public function test_exam_cannot_start_during_practice(): void
    {
        $this->actingAs($this->user)
            ->postJson('/learning/start', [
                'topic' => 'array',
            ])->assertCreated();

        $this->postJson('/learning/exam/start')
            ->assertConflict();
    }
}
