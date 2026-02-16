<?php

namespace App\Http\Resources\Backend;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReadingQuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'passage_id' => $this->passage_id,
            'question' => $this->question,
            'choice_a'=> $this->choice_a,
            'choice_b'=> $this->choice_b,
            'choice_c'=> $this->choice_c,
            'choice_d'=> $this->choice_d,
            'answer' => $this->answer,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
