<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Throwable;
use App\Traits\ApiResponse;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/users
     */
    public function index(): JsonResponse
    {
        try {
            $users = User::with('posts')->get();
            return $this->successResponse($users, 'Users retrieved');
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * POST /api/users
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $plainPassword = Str::random(12);
            $data['password'] = Hash::make($plainPassword);

            $user = User::create($data);

            return $this->successResponse(
                [
                    'user' => $user,
                    'generatedPassword' => $plainPassword,
                ],
                'User created',
                201
            );
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * GET /api/users/{id}
     */
    public function show(User $user): JsonResponse
    {
        try {
            return $this->successResponse($user, 'User retrieved');
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * PUT /api/users/{id}
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        try {
            $user->update($request->validated());
            return $this->successResponse($user, 'User updated');
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * DELETE /api/users/{id}
     */
    public function destroy(User $user): JsonResponse
    {
        try {
            $user->delete();
            return $this->successResponse(null, 'User deleted', 204);
        } catch (Throwable $e) {
            return $this->errorResponse($e);
        }
    }
}
