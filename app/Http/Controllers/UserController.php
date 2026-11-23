<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(UserService $userService)
    {
        Gate::authorize('viewAny', User::class);

        return response()->json(['success' => true, 'data' => $userService->getUsers(15)->items()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request, UserService $userService)
    {
        Gate::authorize('create', User::class);
        $user = $userService->createUser($request->validated());

        return response()->json(['success' => true, 'data' => $user], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, UserService $userService)
    {
        $user = $userService->getUser((int) $id);
        Gate::authorize('view', $user);

        return response()->json(['success' => true, 'data' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, string $id, UserService $userService)
    {
        $user = $userService->getUser((int) $id);
        Gate::authorize('update', $user);
        $userService->updateUser((int) $id, $request->validated());

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, UserService $userService)
    {
        $user = $userService->getUser((int) $id);
        Gate::authorize('delete', $user);
        $userService->deleteUser((int) $id);

        return response()->json(['success' => true], 204);
    }
}
