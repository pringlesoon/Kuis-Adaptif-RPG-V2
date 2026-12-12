<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Question;
use App\Models\QuestionProgress;
use App\Services\QuestionProgressService;
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewLearningTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private QuestionProgressService $progress;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RpgSeeder::class);

        $this->user = User::factory()->create();

        $this->progress = app(
            QuestionProgressService::class
        );
    }

    public function test_wrong_answer_creates_due_question(): void
    {
        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            false
        );

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'mastered' => false,
            'due' => true,
            'attempts' => 1,
            'wrong_attempts' => 1,
        ]);
    }

    public function test_correct_answer_marks_question_mastered(): void
    {
        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            true
        );

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'mastered' => true,
            'due' => false,
            'attempts' => 1,
            'correct_attempts' => 1,
        ]);
    }

    public function test_correct_answer_removes_due_status(): void
    {
        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            false
        );

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            true
        );

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'mastered' => true,
            'due' => false,
            'attempts' => 2,
            'correct_attempts' => 1,
            'wrong_attempts' => 1,
        ]);
    }

    public function test_wrong_answer_removes_mastered_status(): void
    {
        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            true
        );

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            false
        );

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'mastered' => false,
            'due' => true,
            'attempts' => 2,
        ]);
    }

    public function test_guest_cannot_start_review(): void
    {
        $this->postJson('/learning/review/start')
            ->assertUnauthorized();
    }

    public function test_review_requires_due_questions(): void
    {
        $this->actingAs($this->user)
            ->postJson('/learning/review/start')
            ->assertUnprocessable();
    }

    public function test_user_can_start_review(): void
    {
        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            false
        );

        $this->actingAs($this->user)
            ->postJson('/learning/review/start')
            ->assertCreated()
            ->assertJsonPath('session_type', 'review')
            ->assertJsonPath('total', 1)
            ->assertJsonPath(
                'question.qid',
                $question->question_code
            );

        $this->assertDatabaseHas('learning_sessions', [
            'user_id' => $this->user->id,
            'session_type' => 'review',
            'total_questions' => 1,
        ]);
    }

    public function test_review_has_maximum_eight_questions(): void
    {
        $questions = Question::limit(12)->get();

        foreach ($questions as $question) {
            $this->progress->recordAnswer(
                $this->user->id,
                $question,
                false
            );
        }

        $this->actingAs($this->user)
            ->postJson('/learning/review/start')
            ->assertCreated()
            ->assertJsonPath('total', 8);
    }

    public function test_review_is_isolated_between_users(): void
    {
        $otherUser = User::factory()->create();

        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $otherUser->id,
            $question,
            false
        );

        $this->actingAs($this->user)
            ->postJson('/learning/review/start')
            ->assertUnprocessable();
    }

    public function test_user_can_get_review_summary(): void
    {
        $questions = Question::limit(2)->get();

        $this->progress->recordAnswer(
            $this->user->id,
            $questions[0],
            true
        );

        $this->progress->recordAnswer(
            $this->user->id,
            $questions[1],
            false
        );

        $this->actingAs($this->user)
            ->getJson('/learning/review/summary')
            ->assertOk()
            ->assertJsonPath('progress.mastered', 1)
            ->assertJsonPath('progress.due', 1)
            ->assertJsonPath('progress.attempts', 2)
            ->assertJsonPath(
                'progress.correct_attempts',
                1
            )
            ->assertJsonPath(
                'progress.wrong_attempts',
                1
            );
    }

    public function test_user_can_complete_review(): void
    {
        $question = Question::firstOrFail();

        $this->progress->recordAnswer(
            $this->user->id,
            $question,
            false
        );

        $session = $this->actingAs($this->user)
            ->postJson('/learning/review/start')
            ->assertCreated()
            ->json();

        $this->postJson('/learning/answer', [
            'session_id' => $session['session_id'],
            'qid' => $question->question_code,
            'selected_index' => $question->correct_index,
        ])->assertOk()
            ->assertJsonPath('is_correct', true);

        $this->postJson('/learning/next', [
            'session_id' => $session['session_id'],
            'qid' => $question->question_code,
        ])->assertOk()
            ->assertJsonPath('finished', true)
            ->assertJsonPath('result.correct', 1)
            ->assertJsonPath('result.score', 100);

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'mastered' => true,
            'due' => false,
        ]);

        $this->assertDatabaseHas('learning_sessions', [
            'id' => $session['session_id'],
            'session_type' => 'review',
            'correct_answers' => 1,
            'score' => 100,
        ]);
    }

    public function test_practice_wrong_answer_creates_review(): void
    {
        $session = $this->actingAs($this->user)
            ->postJson('/learning/start', [
                'topic' => 'array',
            ])
            ->assertCreated()
            ->json();

        $question = Question::where(
            'question_code',
            $session['question']['qid']
        )->firstOrFail();

        $wrongIndex = (
            $question->correct_index + 1
        ) % count($question->options);

        $this->postJson('/learning/answer', [
            'session_id' => $session['session_id'],
            'qid' => $question->question_code,
            'selected_index' => $wrongIndex,
        ])->assertOk()
            ->assertJsonPath('is_correct', false);

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'due' => true,
            'mastered' => false,
            'wrong_attempts' => 1,
        ]);
    }

    public function test_review_can_filter_by_topic(): void
    {
        $arrayQuestion = Question::whereHas(
            'topic',
            fn ($query) => $query->where(
                'slug',
                'array'
            )
        )->firstOrFail();

        $otherQuestion = Question::where(
            'topic_id',
            '!=',
            $arrayQuestion->topic_id
        )->firstOrFail();

        foreach ([$arrayQuestion, $otherQuestion] as $question) {
            $this->progress->recordAnswer(
                $this->user->id,
                $question,
                false
            );
        }

        $this->actingAs($this->user)
            ->postJson('/learning/review/start', [
                'topic' => 'array',
            ])
            ->assertCreated()
            ->assertJsonPath('total', 1)
            ->assertJsonPath(
                'question.qid',
                $arrayQuestion->question_code
            );
    }

    public function test_retry_records_both_attempts(): void
    {
        $session = $this->actingAs($this->user)
            ->postJson('/learning/start', [
                'topic' => 'array',
            ])
            ->assertCreated()
            ->json();

        $question = Question::where(
            'question_code',
            $session['question']['qid']
        )->firstOrFail();

        $wrongIndex = (
            $question->correct_index + 1
        ) % count($question->options);

        $this->postJson('/learning/answer', [
            'session_id' => $session['session_id'],
            'qid' => $question->question_code,
            'selected_index' => $wrongIndex,
        ])->assertOk();

        $this->postJson('/learning/retry', [
            'session_id' => $session['session_id'],
        ])->assertOk();

        $this->postJson('/learning/answer', [
            'session_id' => $session['session_id'],
            'qid' => $question->question_code,
            'selected_index' => $question->correct_index,
        ])->assertOk();

        $this->assertDatabaseHas('question_progress', [
            'user_id' => $this->user->id,
            'question_id' => $question->id,
            'attempts' => 2,
            'correct_attempts' => 1,
            'wrong_attempts' => 1,
            'mastered' => true,
            'due' => false,
        ]);
    }
}
