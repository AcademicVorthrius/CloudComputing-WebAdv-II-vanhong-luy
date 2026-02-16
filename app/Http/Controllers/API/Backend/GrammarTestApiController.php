<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\GrammarQuestionResource;
use App\Models\GrammarQuestion;

class GrammarTestApiController extends Controller
{

    public function index()
    {
    $questions = GrammarQuestion::all();

    return GrammarQuestionResource::collection($questions);
    }

    public function show(GrammarQuestion $question)
    {
        return new GrammarQuestionResource($question);
    }

    public function delete(GrammarQuestion $question)
    {
        $question->delete();

        return response()->json([
            'message' => 'Question deleted successfully.'
        ], 200);
    }

}

