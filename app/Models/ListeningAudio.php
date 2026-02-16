<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListeningAudio extends Model
{
    protected $table = 'listening_audios';
    protected $fillable = [
        'file_path',
        'category',
    ];

    public function questions()
    {
        return $this->hasMany(ListeningQuestion::class, 'audio_id');
    }

}
