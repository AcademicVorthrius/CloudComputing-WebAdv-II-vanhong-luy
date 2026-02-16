<?php

namespace App\Http\Resources\Backend;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResultResource extends JsonResource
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
            'user_id' => $this->user_id,
            'score'=> $this->score,
            'grammar'=>$this->grammar,
            'reading'=> $this->reading,
            'writing'=>$this->writing,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
