<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListeningQuestion extends Model
{
    protected $fillable = [
        'audio_id',
        'question',
        'choice_a',
        'choice_b',
        'choice_c',
        'choice_d',
        'answer'
    ];

    public function audio()
    {
        return $this->belongsTo(ListeningAudio::class, 'audio_id');
    }
}

