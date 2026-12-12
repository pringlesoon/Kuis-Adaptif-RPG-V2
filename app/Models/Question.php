<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';
    protected $fillable = ['topic_id', 'question_code', 'question', 'options', 'correct_index', 'difficulty', 'explanation', 'hint', 'position'];
    protected function casts(): array
    {
        return ['options' => 'array', 'correct_index' => 'integer', 'difficulty' => 'integer'];
    }
    protected $hidden = ['correct_index', 'explanation'];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function questionProgress()
    {
        return $this->hasMany(QuestionProgress::class);
    }

    public function learningAnswers()
    {
        return $this->hasMany(LearningAnswer::class);
    }
}
