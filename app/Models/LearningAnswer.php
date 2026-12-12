<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningAnswer extends Model
{
    protected $table = 'learning_answers';
    protected $fillable = ['learning_session_id', 'question_id', 'selected_index', 'is_correct', 'difficulty', 'response_time_seconds'];
    protected function casts(): array
    {
        return ['is_correct' => 'boolean'];
    }

    public function learningSession()
    {
        return $this->belongsTo(LearningSession::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
