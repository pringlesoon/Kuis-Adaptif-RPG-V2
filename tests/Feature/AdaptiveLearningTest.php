<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Topic;
use App\Models\Question;
use App\Models\QuestionProgress;
use App\Services\QuestionBankService;
use App\Services\AdaptiveLearningService;
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdaptiveLearningTest extends TestCase
{
    use RefreshDatabase;

    protected AdaptiveLearningService $adaptive;

    protected QuestionBankService $bank;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RpgSeeder::class);

        $this->adaptive = app(
            AdaptiveLearningService::class
        );

        $this->bank = app(
            QuestionBankService::class
        );
    }

    public function test_question_bank_is_available(): void
    {
        $this->assertCount(
            8,
            $this->bank->getTopics()
        );

        $this->assertDatabaseCount('questions', 48);

        $this->assertCount(
            6,
            $this->bank->getTopicQuestions('array')
        );
    }

    public function test_public_question_hides_answers(): void
    {
        $question = $this->bank->getQuestion('array:0');

        $data = $this->bank->publicQuestion($question);

        $this->assertArrayHasKey('soal', $data);

        $this->assertArrayHasKey('pilihan', $data);

        $this->assertArrayNotHasKey('correct_index', $data);

        $this->assertArrayNotHasKey('benar', $data);

        $this->assertArrayNotHasKey('explanation', $data);

        $this->assertArrayNotHasKey('penjelasan', $data);

        $this->assertArrayNotHasKey('hint', $data);

        $this->assertArrayNotHasKey('petunjuk', $data);
    }

    public function test_correct_answer_increases_difficulty(): void
    {
        $this->assertSame(
            3,
            $this->adaptive->nextDifficulty(2, true)
        );
    }

    public function test_wrong_answer_decreases_difficulty(): void
    {
        $this->assertSame(
            1,
            $this->adaptive->nextDifficulty(2, false)
        );
    }

    public function test_difficulty_stays_within_limits(): void
    {
        $this->assertSame(
            3,
            $this->adaptive->nextDifficulty(3, true)
        );

        $this->assertSame(
            1,
            $this->adaptive->nextDifficulty(1, false)
        );
    }

    public function test_due_question_has_higher_priority(): void
    {
        $normal = $this->adaptive->calculatePriority(
            2, 2, false, false
        );

        $due = $this->adaptive->calculatePriority(
            2, 2, true, false
        );

        $this->assertLessThan($normal, $due);
    }

    public function test_mastered_question_has_lower_priority(): void
    {
        $normal = $this->adaptive->calculatePriority(
            2, 2, false, false
        );

        $mastered = $this->adaptive->calculatePriority(
            2, 2, false, true
        );

        $this->assertGreaterThan($normal, $mastered);
    }

    public function test_all_topic_questions_are_candidates(): void
    {
        $topic = Topic::where('slug', 'array')
            ->firstOrFail();

        $candidates = $this->adaptive
            ->getPracticeCandidates($topic->id);

        $this->assertCount(6, $candidates);
    }

    public function test_used_question_is_not_selected_again(): void
    {
        $user = User::factory()->create();

        $candidates = $this->bank
            ->getTopicQuestions('array');

        $first = $this->adaptive->selectNextQuestion(
            $user->id,
            $candidates,
            [],
            2
        );

        $second = $this->adaptive->selectNextQuestion(
            $user->id,
            $candidates,
            [$first->id],
            2
        );

        $this->assertNotNull($second);

        $this->assertNotSame(
            $first->id,
            $second->id
        );
    }

    public function test_due_question_is_selected_first(): void
    {
        $user = User::factory()->create();

        $candidates = $this->bank
            ->getTopicQuestions('array');

        $question = $candidates
            ->firstWhere('difficulty', 2);

        QuestionProgress::create([
            'user_id' => $user->id,
            'question_id' => $question->id,
            'mastered' => false,
            'due' => true,
        ]);

        $selected = $this->adaptive->selectNextQuestion(
            $user->id,
            $candidates,
            [],
            2
        );

        $this->assertSame(
            $question->id,
            $selected->id
        );
    }

    public function test_review_only_returns_due_questions(): void
    {
        $user = User::factory()->create();

        $question = Question::firstOrFail();

        QuestionProgress::create([
            'user_id' => $user->id,
            'question_id' => $question->id,
            'mastered' => false,
            'due' => true,
        ]);

        $review = $this->adaptive
            ->getReviewCandidates($user->id);

        $this->assertCount(1, $review);

        $this->assertSame(
            $question->id,
            $review->first()->id
        );
    }

    public function test_exam_contains_ten_unique_questions(): void
    {
        $questions = $this->adaptive->getExamQuestions();

        $this->assertCount(10, $questions);

        $this->assertCount(
            10,
            $questions->pluck('id')->unique()
        );
    }

    public function test_xp_is_calculated_correctly(): void
    {
        $this->assertSame(
            10,
            $this->adaptive->calculateXP(1, true)
        );

        $this->assertSame(
            15,
            $this->adaptive->calculateXP(2, true)
        );

        $this->assertSame(
            20,
            $this->adaptive->calculateXP(3, true)
        );

        $this->assertSame(
            0,
            $this->adaptive->calculateXP(3, false)
        );
    }
}
