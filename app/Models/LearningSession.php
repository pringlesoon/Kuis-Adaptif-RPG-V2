<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningSession extends Model
{
    protected $table = 'learning_sessions';
    protected $fillable = ['user_id', 'topic_id', 'session_type', 'total_questions', 'correct_answers', 'wrong_answers', 'score', 'xp_earned', 'duration_seconds', 'passed', 'started_at', 'completed_at'];
    protected function casts(): array
    {
        return ['passed' => 'boolean', 'started_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function answers()
    {
        return $this->hasMany(LearningAnswer::class);
    }
}
