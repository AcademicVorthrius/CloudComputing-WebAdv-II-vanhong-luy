<?php

namespace App\Http\Controllers\API\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UserAnswerReading;
use App\Http\Resources\Frontend\ReadingAnswerResource;

class ReadingAnswerApiController extends Controller
{

    public function index()
    {
        $answers = UserAnswerReading::with('question')->get();

        return ReadingAnswerResource::collection($answers);
    }

    public function show(UserAnswerReading $question)
    {
        $question->load('question');
        return new ReadingAnswerResource($question);
    }
}
