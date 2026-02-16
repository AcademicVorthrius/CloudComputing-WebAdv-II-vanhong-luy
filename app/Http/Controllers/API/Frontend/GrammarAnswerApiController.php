<?php

namespace App\Http\Controllers\API\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UserAnswerGrammar;
use App\Http\Resources\Frontend\GrammarAnswerResource;

class GrammarAnswerApiController extends Controller
{

    public function index()
    {
        $answers = UserAnswerGrammar::with('question')->get(); // load related GrammarQuestion

        return GrammarAnswerResource::collection($answers);
    }

    public function show(UserAnswerGrammar $question)
    {
        $question->load('question'); // ensure related GrammarQuestion is loaded
        return new GrammarAnswerResource($question);
    }
}
