<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAnswerWriting extends Model
{
    protected $table = 'user_answers_writing';

    protected $fillable = ['user_id', 'paragraph_id', 'block_number', 'answer', 'is_correct'];

    public function paragraph()
    {
        return $this->belongsTo(WritingParagraph::class, 'paragraph_id');
    }
}

