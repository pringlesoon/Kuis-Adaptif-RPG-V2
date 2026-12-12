<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuestionProgress;
use Illuminate\Support\Facades\DB;

class QuestionProgressService
{
    public function recordAnswer(
        int $userId,
        Question $question,
        bool $isCorrect
    ): QuestionProgress {
        return DB::transaction(function () use (
            $userId,
            $question,
            $isCorrect
        ) {
            $progress = QuestionProgress::firstOrCreate(
                [
                    'user_id' => $userId,
                    'question_id' => $question->id,
                ],
                [
                    'mastered' => false,
                    'due' => false,
                    'attempts' => 0,
                    'correct_attempts' => 0,
                    'wrong_attempts' => 0,
                ]
            );

            $progress->attempts++;

            if ($isCorrect) {
                $progress->correct_attempts++;
                $progress->mastered = true;
                $progress->due = false;
            } else {
                $progress->wrong_attempts++;
                $progress->mastered = false;
                $progress->due = true;
            }

            $progress->last_answered_at = now();

            $progress->save();

            return $progress;
        });
    }

    public function getSummary(int $userId): array
    {
        $progress = QuestionProgress::query()
            ->where('user_id', $userId)
            ->get();

        return [
            'mastered' => $progress
                ->where('mastered', true)
                ->count(),

            'due' => $progress
                ->where('due', true)
                ->count(),

            'attempts' => (int) $progress
                ->sum('attempts'),

            'correct_attempts' => (int) $progress
                ->sum('correct_attempts'),

            'wrong_attempts' => (int) $progress
                ->sum('wrong_attempts'),
        ];
    }
}
