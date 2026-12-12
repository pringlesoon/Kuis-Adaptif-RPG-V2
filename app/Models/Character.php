<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $table = 'characters';
    protected $fillable = ['user_id', 'name', 'avatar', 'character_class', 'color'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
