<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\ResultResource;
use App\Models\Result;

class ResultApiController extends Controller
{

    public function index()
    {
    $result = Result::all();

    return ResultResource::collection($result);
    }

    public function show(Result $result)
    {
        return new ResultResource($result);
    }

    public function delete(Resnult $result)
    {
        $question->delete();

        return response()->json([
            'message' => 'result deleted successfully.'
        ], 200);
    }
}

