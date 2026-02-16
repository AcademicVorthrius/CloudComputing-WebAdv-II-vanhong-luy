<?php

namespace App\Http\Controllers\API\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UserAnswerWriting;
use App\Http\Resources\Frontend\WritingAnswerResource;

class WritingAnswerApiController extends Controller
{

    public function index()
    {
        $answers = UserAnswerWriting::with('paragraph')->get();

        return WritingAnswerResource::collection($answers);
    }

    public function show(UserAnswerWriting $paragraph)
    {
        $paragraph->load('paragraph');
        return new WritingAnswerResource($paragraph);
    }
}
