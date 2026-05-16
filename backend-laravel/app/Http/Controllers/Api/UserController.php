<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class UserController extends Controller
{
    public function __construct(private readonly UserService $users)
    {
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection($this->users->all());
    }

    public function pending(): AnonymousResourceCollection
    {
        return UserResource::collection($this->users->byStatus(UserStatus::PENDING));
    }

    public function show(int $id): UserResource
    {
        return new UserResource($this->users->find($id));
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->users->create($request->validated());

        return (new UserResource($user))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(UpdateUserRequest $request, int $id): UserResource
    {
        $statusInput = $request->input('status');
        $status = $statusInput ? UserStatus::from($statusInput) : null;

        $roleInput = $request->input('role');
        $role = $roleInput ? UserRole::from($roleInput) : null;

        $user = $this->users->update(
            $id,
            $request->input('name'),
            $request->input('email'),
            $request->input('password'),
            $status,
            $role,
        );

        return new UserResource($user);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->users->delete($id);

        return response()->json(['message' => 'deleted']);
    }
}
