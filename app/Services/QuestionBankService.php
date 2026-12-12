<?php

namespace App\Services;

use App\Models\Topic;
use App\Models\Question;
use Illuminate\Support\Collection;

class QuestionBankService
{
    public function getTopics(): Collection
    {
        return Topic::query()
            ->withCount('questions')
            ->orderBy('position')
            ->get()
            ->map(fn (Topic $topic) => [
                'id' => $topic->slug,
                'nama' => $topic->name,
                'deskripsi' => $topic->description,
                'jumlah_soal' => $topic->questions_count,
            ]);
    }

    public function getTopicQuestions(string $slug): Collection
    {
        $topic = Topic::where('slug', $slug)->firstOrFail();

        return Question::query()
            ->where('topic_id', $topic->id)
            ->with('topic')
            ->orderBy('position')
            ->get();
    }

    public function getQuestion(string $code): Question
    {
        return Question::query()
            ->with('topic')
            ->where('question_code', $code)
            ->firstOrFail();
    }

    public function publicQuestion(Question $question): array
    {
        return [
            'qid' => $question->question_code,
            'topik' => $question->topic->slug,
            'tingkat' => $question->difficulty,
            'soal' => $question->question,
            'pilihan' => $question->options,
        ];
    }

    public function checkAnswer(
        Question $question,
        int $selectedIndex
    ): bool {
        return $selectedIndex === $question->correct_index;
    }

    public function getFeedback(
        Question $question,
        int $selectedIndex
    ): array {
        return [
            'is_correct' => $this->checkAnswer(
                $question,
                $selectedIndex
            ),
            'correct_index' => $question->correct_index,
            'explanation' => $question->explanation,
        ];
    }
}
