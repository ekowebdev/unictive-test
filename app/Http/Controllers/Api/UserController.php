<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponseTrait;

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $users = $this->userService->getAllUsers($perPage);
        return $this->paginationResponse(UserResource::collection($users), 'Users retrieved successfully');
    }

    public function store(StoreUserRequest $request)
    {
        $user = $this->userService->createUser($request->validated());
        return $this->successResponse(new UserResource($user), 'User created successfully', 201);
    }

    public function show($id)
    {
        $user = $this->userService->getUserById($id);
        return $this->successResponse(new UserResource($user), 'User retrieved successfully');
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = $this->userService->updateUser($id, $request->validated());
        return $this->successResponse(new UserResource($user), 'User updated successfully');
    }

    public function destroy($id)
    {
        if (auth()->id() == $id) {
            return $this->errorResponse('You cannot delete your own account.', 403);
        }

        $this->userService->deleteUser($id);
        return $this->successResponse(null, 'User deleted successfully');
    }
}
