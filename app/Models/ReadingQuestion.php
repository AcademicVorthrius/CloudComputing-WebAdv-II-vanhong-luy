<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingQuestion extends Model
{
    protected $fillable = [
        'passage_id', 'question', 'choice_a', 'choice_b', 'choice_c', 'choice_d', 'answer'
    ];

    public function passage()
    {
        return $this->belongsTo(ReadingPassage::class, 'passage_id');
    }
}

