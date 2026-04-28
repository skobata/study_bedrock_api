<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Http\Requests\User\IndexRequest;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * @var int 1ページあたりのデフォルトのアイテム数
     */
    private const DEFAULT_LIMIT = 50;

    /**
     * Display a listing of the resource.
     * 
     * @param IndexRequest $request
     */
    public function index(IndexRequest $request)
    {
        $users = User::select([
            'id',
            'email',
            'name',
            'user_type',
        ])->orderBy('id')
            ->paginate(
                $request->validated('perpage') ?? self::DEFAULT_LIMIT
            );

        return response()->json($users, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param StoreRequest $request
     */
    public function store(StoreRequest $request)
    {
        $user = User::create([
            'email' => $request->validated('email'),
            'name' => $request->validated('name'),
            'password' => Hash::make($request->validated('password')),
            'user_type' => $request->validated('user_type'),
        ]);
        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'user_type' => $user->user_type->value,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     * 
     * @param AdminRequest $request
     * @param User $user
     */
    public function show(
        AdminRequest $request,
        User $user
    ) {
        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'user_type' => $user->user_type->value,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     * 
     * @param UpdateRequest $request
     * @param User $user
     */
    public function update(
        UpdateRequest $request,
        User $user
    ) {
        $user->fill([
            'email' => $request->validated('email') ?? $user->email,
            'name' => $request->validated('name') ?? $user->name,
            'user_type' => $request->validated('user_type') ?? $user->user_type,
        ]);

        // 変更があった場合のみ保存
        if ($user->isDirty()) {
            $user->save();
        }

        return response()->json([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'user_type' => $user->user_type->value,
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     * 
     * @param AdminRequest $request
     * @param User $user
     */
    public function destroy(
        AdminRequest $request,
        User $user
    ) {
        $user->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
