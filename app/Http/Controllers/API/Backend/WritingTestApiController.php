<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\WritingAnswerResource;
use App\Http\Resources\Backend\WritingParagraphResource;
use App\Models\WritingAnswer;
use App\Models\WritingParagraph;

class WritingTestApiController extends Controller
{

    public function index()
    {
    $paragraph = WritingParagraph::all();

    return WritingParagraphResource::collection($paragraph);
    }

    public function show(WritingParagraph $paragraph)
    {
        return new WritingParagraphResource($paragraph);
    }

    public function index_answer()
    {
        $paragraph = WritingAnswer::all();

        return WritingAnswerResource::collection($paragraph);
    }

    public function show_answer(WritingAnswer $answer)
    {
        return new WritingAnswerResource($answer);
    }

    public function delete(WritingQuestion $paragraph)
    {
        $question->delete();

        return response()->json([
            'message' => 'Question deleted successfully.'
        ], 200);
    }
}

