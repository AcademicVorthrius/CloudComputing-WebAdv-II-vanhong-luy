<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\ListeningAudioResource;
use App\Http\Resources\Backend\ListeningQuestionResource;
use App\Models\ListeningAudio;
use App\Models\ListeningQuestion;

class ListeningTestApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'questions' => ListeningQuestionResource::collection(ListeningQuestion::all()),
        ]);
    }

    public function index_audio()
    {
        return response()->json([
            'audios' => ListeningAudioResource::collection(ListeningAudio::all()),
        ]);
    }

    public function show(ListeningQuestion $question)
    {
        return new ListeningQuestionResource($question);
    }

    public function show_audio(ListeningAudio $audio)
    {
        return new ListeningAudioResource($audio);
    }

    public function delete(ListeningQuestion $question)
    {
        $question->delete();

        return response()->json([
            'message' => 'Question deleted successfully.'
        ], 200);
    }
}
