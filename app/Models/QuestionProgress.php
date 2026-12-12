<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionProgress extends Model
{
    protected $table = 'question_progress';
    protected $fillable = ['user_id', 'question_id', 'mastered', 'due', 'attempts', 'correct_attempts', 'wrong_attempts', 'last_answered_at'];
    protected function casts(): array
    {
        return ['mastered' => 'boolean', 'due' => 'boolean', 'last_answered_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
