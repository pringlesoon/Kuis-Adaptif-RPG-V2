<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningProgress extends Model
{
    protected $table = 'learning_progress';
    protected $fillable = ['user_id', 'total_xp', 'level', 'study_streak', 'last_study_date'];
    protected function casts(): array
    {
        return ['last_study_date' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
