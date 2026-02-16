<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAnswerReading extends Model
{
    protected $table = 'user_answers_reading';

    protected $fillable = [
      'user_id',
      'question_id',
      'answer',
      'is_correct',
    ];

    public function question()
    {
        return $this->belongsTo(GrammarQuestion:: class, 'question_id');
    }

    public function selectedOption()
    {
        return $this->belongsTo(GrammarQuestion:: class, 'answer');
    }
}
