<?php

namespace App\Http\Controllers\API\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UserAnswerListening;
use App\Http\Resources\Frontend\ListeningAnswerResource;

class ListeningAnswerApiController extends Controller
{

    public function index()
    {
        $answers = UserAnswerListening::with('question')->get();

        return ListeningAnswerResource::collection($answers);
    }

    public function show(UserAnswerListening $question)
    {
        $question->load('question');
        return new ListeningAnswerResource($question);
    }
}
