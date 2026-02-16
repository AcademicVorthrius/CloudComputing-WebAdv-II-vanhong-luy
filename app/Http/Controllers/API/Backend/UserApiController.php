<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\UserResource;
use App\Models\User;

class UserApiController extends Controller
{

    public function index()
    {
    $user = User::all();

    return UserResource::collection($user);
    }

    public function show(User $user)
    {
        return new UserResource($user);
    }
    
    public function delete(User $user)
    {
        $question->delete();

        return response()->json([
            'message' => 'user deleted successfully.'
        ], 200);
    }
}

