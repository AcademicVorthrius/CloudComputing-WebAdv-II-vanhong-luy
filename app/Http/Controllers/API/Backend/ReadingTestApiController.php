<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\ReadingPassageResource;
use App\Http\Resources\Backend\ReadingQuestionResource;
use App\Models\ReadingPassage;
use App\Models\ReadingQuestion;

class ReadingTestApiController extends Controller
{

    public function index()
    {
    $questions = ReadingQuestion::all();

    return ReadingQuestionResource::collection($questions);
    }

    public function show(ReadingQuestion $question)
    {
        return new ReadingQuestionResource($question);
    }

    public function index_passage()
    {
        $passages = ReadingPassage::all();

        return ReadingPassageResource::collection($passages);
    }

    public function show_passage(ReadingPassage $passage)
    {
        return new ReadingPassageResource($passage);
    }

    public function delete(ReadingQuestion $question)
    {
        $question->delete();

        return response()->json([
            'message' => 'Question deleted successfully.'
        ], 200);
    }
}

