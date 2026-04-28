<?php

namespace App\Http\Controllers;

use App\Auth\UserAuth;
use App\Http\Requests\Me\UpdateRequest;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class MeController extends Controller
{
    /**
     * Display the authenticated user's information.
     * 
     * @param UserRequest $request
     */
    public function show()
    {
        $user = UserAuth::user();
        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'user_type' => $user->user_type,
        ], Response::HTTP_OK);
    }

    /**
     * Update the authenticated user's information.
     * 
     * @param UpdateRequest $request
     */
    public function update(UpdateRequest $request)
    {
        $user = UserAuth::user();

        $user->fill([
            'email' => $request->validated('email') ?? $user->email,
            'name' => $request->validated('name') ?? $user->name,
            'password' => !is_null($request->validated('password'))
                ? Hash::make($request->validated('password')) : $user->password,
        ]);

        Log::debug($request->validated());
        Log::debug($user->toArray());

        // 変更がある場合のみ保存
        if ($user->isDirty()) {
            $user->save();
        }

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'userType' => $user->user_type,
        ], Response::HTTP_OK);
    }
}
