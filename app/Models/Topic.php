<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    protected $table = 'topics';
    protected $fillable = ['slug', 'name', 'description', 'position'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function learningSessions()
    {
        return $this->hasMany(LearningSession::class);
    }
}
