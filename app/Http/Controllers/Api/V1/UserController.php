<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Models\User;

final class UserController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        return response()->json([
            'success' => true,
            'message' => "User info successfully loaded!",
            'user' => new UserResource($user)
        ]);
    }
    public function update (Request $request): JsonResponse
    {
        $user = auth()->user();
        $exists = User::query()->where('email',$request->email)->where('id','<>',$user->id)->exists();
        if($exists){
            return response()->json([
                'errors' => ['email'=> ['User already registered!']]
            ],Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $user->email = $request->email;
        $user->save();
        return response()->json([
            'success' => true
        ]);
    }
}
