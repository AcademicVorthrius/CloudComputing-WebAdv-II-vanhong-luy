<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WritingParagraph extends Model
{
    protected $fillable = ['paragraph', 'answer_bank', 'category'];
    public $timestamps = false;
    public function answers()
    {
        return $this->hasMany(WritingAnswer::class, 'paragraph_id');
    }
}
