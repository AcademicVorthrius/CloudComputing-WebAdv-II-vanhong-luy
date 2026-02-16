<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingPassage extends Model
{
    protected $fillable = ['passage', 'category'];

    public function questions()
    {
        return $this->hasMany(ReadingQuestion::class, 'passage_id');
    }
}

