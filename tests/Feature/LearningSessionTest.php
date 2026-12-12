<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Question;
use App\Models\LearningSession;
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningSessionTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RpgSeeder::class);

        $this->user = User::factory()->create();
    }

    private function startPractice(): array
    {
        return $this->actingAs($this->user)
            ->postJson('/learning/start', [
                'topic' => 'array',
            ])
            ->assertCreated()
            ->json();
    }

    private function answerQuestion(
        array $data,
        bool $correct = true
    ) {
        $question = Question::where(
            'question_code',
            $data['question']['qid']
        )->firstOrFail();

        $index = $correct
            ? $question->correct_index
            : ($question->correct_index + 1)
                % count($question->options);

        return $this->postJson('/learning/answer', [
            'session_id' => $data['session_id'],
            'qid' => $question->question_code,
            'selected_index' => $index,
        ]);
    }

    private function nextQuestion(array $data)
    {
        return $this->postJson('/learning/next', [
            'session_id' => $data['session_id'],
            'qid' => $data['question']['qid'],
        ]);
    }

    public function test_guest_cannot_start_learning(): void
    {
        $this->postJson('/learning/start', [
            'topic' => 'array',
        ])->assertUnauthorized();
    }

    public function test_user_can_get_topics(): void
    {
        $this->actingAs($this->user)
            ->getJson('/learning/topics')
            ->assertOk()
            ->assertJsonCount(8, 'topics');
    }

    public function test_user_can_start_practice(): void
    {
        $data = $this->startPractice();

        $this->assertSame(5, $data['total']);

        $this->assertSame(2, $data['target']);

        $this->assertSame(3, $data['lives']);

        $this->assertDatabaseHas('learning_sessions', [
            'id' => $data['session_id'],
            'user_id' => $this->user->id,
            'session_type' => 'latihan',
        ]);
    }

    public function test_invalid_topic_is_rejected(): void
    {
        $this->actingAs($this->user)
            ->postJson('/learning/start', [
                'topic' => 'invalid-topic',
            ])
            ->assertUnprocessable();
    }

    public function test_question_does_not_expose_answer(): void
    {
        $data = $this->startPractice();

        $this->assertArrayNotHasKey(
            'correct_index',
            $data['question']
        );

        $this->assertArrayNotHasKey(
            'explanation',
            $data['question']
        );

        $this->assertArrayNotHasKey(
            'hint',
            $data['question']
        );
    }

    public function test_current_question_can_be_restored(): void
    {
        $data = $this->startPractice();

        $this->getJson('/learning/current')
            ->assertOk()
            ->assertJsonPath(
                'question.qid',
                $data['question']['qid']
            );
    }

    public function test_correct_answer_is_validated(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data)
            ->assertOk()
            ->assertJsonPath('is_correct', true)
            ->assertJsonPath('target', 3);
    }

    public function test_wrong_answer_decreases_target(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data, false)
            ->assertOk()
            ->assertJsonPath('is_correct', false)
            ->assertJsonPath('target', 1)
            ->assertJsonPath('can_retry', true)
            ->assertJsonPath('correct_index', null);
    }

    public function test_duplicate_answer_is_rejected(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data)->assertOk();

        $this->answerQuestion($data)
            ->assertStatus(409);
    }

    public function test_wrong_question_is_rejected(): void
    {
        $data = $this->startPractice();

        $this->postJson('/learning/answer', [
            'session_id' => $data['session_id'],
            'qid' => 'invalid-question',
            'selected_index' => 0,
        ])->assertUnprocessable();
    }

    public function test_wrong_session_id_is_rejected(): void
    {
        $data = $this->startPractice();

        $this->postJson('/learning/answer', [
            'session_id' => $data['session_id'] + 999,
            'qid' => $data['question']['qid'],
            'selected_index' => 0,
        ])->assertForbidden();
    }

    public function test_invalid_option_is_rejected(): void
    {
        $data = $this->startPractice();

        $this->postJson('/learning/answer', [
            'session_id' => $data['session_id'],
            'qid' => $data['question']['qid'],
            'selected_index' => 999,
        ])->assertUnprocessable();
    }

    public function test_user_can_use_life_skill(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data, false)
            ->assertOk();

        $this->postJson('/learning/retry', [
            'session_id' => $data['session_id'],
        ])
            ->assertOk()
            ->assertJsonPath('lives', 2)
            ->assertJsonPath('retried', true)
            ->assertJsonPath('answered', false);
    }

    public function test_life_skill_cannot_be_used_twice(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data, false)
            ->assertOk();

        $this->postJson('/learning/retry', [
            'session_id' => $data['session_id'],
        ])->assertOk();

        $this->postJson('/learning/retry', [
            'session_id' => $data['session_id'],
        ])->assertUnprocessable();
    }

    public function test_excluded_answer_cannot_be_selected(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data, false)
            ->assertOk();

        $retry = $this->postJson('/learning/retry', [
            'session_id' => $data['session_id'],
        ])->assertOk()->json();

        $this->postJson('/learning/answer', [
            'session_id' => $data['session_id'],
            'qid' => $data['question']['qid'],
            'selected_index' => $retry['excluded_index'],
        ])->assertUnprocessable();
    }

    public function test_retry_correct_answer_gives_half_xp(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data, false)
            ->assertOk();

        $this->postJson('/learning/retry', [
            'session_id' => $data['session_id'],
        ])->assertOk();

        $question = Question::where(
            'question_code',
            $data['question']['qid']
        )->firstOrFail();

        $normalXP = match ($question->difficulty) {
            1 => 10,
            2 => 15,
            3 => 20,
        };

        $this->answerQuestion($data)
            ->assertOk()
            ->assertJsonPath(
                'xp',
                (int) ceil($normalXP / 2)
            );
    }

    public function test_cannot_skip_unanswered_question(): void
    {
        $data = $this->startPractice();

        $this->nextQuestion($data)
            ->assertUnprocessable();
    }

    public function test_next_question_is_different(): void
    {
        $data = $this->startPractice();

        $this->answerQuestion($data)->assertOk();

        $next = $this->nextQuestion($data)
            ->assertOk()
            ->json();

        $this->assertNotSame(
            $data['question']['qid'],
            $next['question']['qid']
        );

        $this->assertDatabaseCount(
            'learning_answers',
            1
        );
    }

    public function test_user_can_complete_practice(): void
    {
        $data = $this->startPractice();

        $sessionId = $data['session_id'];

        $used = [];

        for ($i = 0; $i < 5; $i++) {

            $qid = $data['question']['qid'];

            $this->assertNotContains($qid, $used);

            $used[] = $qid;

            $this->answerQuestion($data)->assertOk();

            $data = $this->nextQuestion($data)
                ->assertOk()
                ->json();
        }

        $this->assertTrue($data['finished']);

        $this->assertSame(
            5,
            $data['result']['correct']
        );

        $this->assertSame(
            100,
            $data['result']['score']
        );

        $this->assertDatabaseCount(
            'learning_answers',
            5
        );

        $session = LearningSession::findOrFail(
            $sessionId
        );

        $this->assertNotNull(
            $session->completed_at
        );

        $this->assertEquals(
            5,
            $session->correct_answers
        );
    }

    public function test_completed_session_cannot_be_reused(): void
    {
        $data = $this->startPractice();

        for ($i = 0; $i < 5; $i++) {
            $this->answerQuestion($data)->assertOk();

            $data = $this->nextQuestion($data)
                ->assertOk()
                ->json();
        }

        $this->getJson('/learning/current')
            ->assertNotFound();
    }

    public function test_another_active_session_is_rejected(): void
    {
        $this->startPractice();

        $this->postJson('/learning/start', [
            'topic' => 'array',
        ])->assertStatus(409);
    }
}