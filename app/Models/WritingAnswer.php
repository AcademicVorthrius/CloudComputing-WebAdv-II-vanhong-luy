<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WritingAnswer extends Model
{
    protected $fillable = ['correct_answer', 'block_number', 'paragraph_id'];

    public function paragraph()
    {
        return $this->belongsTo(WritingParagraph::class, 'paragraph_id');
    }
}

