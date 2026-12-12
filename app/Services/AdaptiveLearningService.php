<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuestionProgress;
use Illuminate\Support\Collection;

class AdaptiveLearningService
{
    public const INITIAL_DIFFICULTY = 2;

    public const MIN_DIFFICULTY = 1;

    public const MAX_DIFFICULTY = 3;

    public const PRACTICE_LIMIT = 5;

    public const REVIEW_LIMIT = 8;

    public const EXAM_LIMIT = 10;

    public function calculatePriority(
        int $difficulty,
        int $target,
        bool $due = false,
        bool $mastered = false
    ): float {
        $difficultyScore = abs($difficulty - $target) * 2;

        $reviewPriority = $due ? -2 : 0;

        $masteredPenalty = $mastered ? 1.5 : 0;

        return $difficultyScore
            + $reviewPriority
            + $masteredPenalty;
    }

    public function nextDifficulty(
        int $target,
        bool $isCorrect
    ): int {
        if ($isCorrect) {
            return min(
                self::MAX_DIFFICULTY,
                $target + 1
            );
        }

        return max(
            self::MIN_DIFFICULTY,
            $target - 1
        );
    }

    public function selectNextQuestion(
        int $userId,
        Collection $candidates,
        array $usedQuestionIds,
        int $target
    ): ?Question {
        $remaining = $candidates
            ->reject(fn (Question $question) =>
                in_array(
                    $question->id,
                    $usedQuestionIds,
                    true
                )
            )
            ->values();

        if ($remaining->isEmpty()) {
            return null;
        }

        $progress = QuestionProgress::query()
            ->where('user_id', $userId)
            ->whereIn(
                'question_id',
                $remaining->pluck('id')->all()
            )
            ->get()
            ->keyBy('question_id');

        $bestQuestion = null;

        $bestScore = INF;

        foreach ($remaining as $question) {
            $record = $progress->get($question->id);

            $score = $this->calculatePriority(
                $question->difficulty,
                $target,
                (bool) ($record?->due ?? false),
                (bool) ($record?->mastered ?? false)
            );

            if ($score < $bestScore) {
                $bestScore = $score;
                $bestQuestion = $question;
            }
        }

        return $bestQuestion;
    }

    public function getPracticeCandidates(
        int $topicId
    ): Collection {
        return Question::query()
            ->where('topic_id', $topicId)
            ->with('topic')
            ->get()
            ->shuffle()
            ->values();
    }

    public function getReviewCandidates(
        int $userId,
        ?int $topicId = null
    ): Collection {
        $questionIds = QuestionProgress::query()
            ->where('user_id', $userId)
            ->where('due', true)
            ->pluck('question_id');

        return Question::query()
            ->whereIn('id', $questionIds)
            ->when(
                $topicId !== null,
                fn ($query) =>
                    $query->where('topic_id', $topicId)
            )
            ->with('topic')
            ->get()
            ->shuffle()
            ->take(self::REVIEW_LIMIT)
            ->values();
    }

    public function getExamQuestions(): Collection
    {
        return Question::query()
            ->with('topic')
            ->inRandomOrder()
            ->limit(self::EXAM_LIMIT)
            ->get();
    }

    public function calculateXP(
        int $difficulty,
        bool $isCorrect
    ): int {
        if (!$isCorrect) {
            return 0;
        }

        return match ($difficulty) {
            1 => 10,
            2 => 15,
            3 => 20,
            default => 0,
        };
    }
}
