<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ApproveUserRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    public function authenticate(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->auth->authenticate(
                $request->string('email')->toString(),
                $request->string('password')->toString(),
            );
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        } catch (AuthenticationException $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }

        return response()->json([
            'access_token' => $result['token'],
            'token_type' => 'Bearer',
            'user' => new UserResource($result['user']),
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $this->auth->register(
                $request->string('name')->toString(),
                $request->string('email')->toString(),
                $request->string('password')->toString(),
            );
        } catch (ValidationException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json(
            ['message' => 'Registrace uživatele proběhla úspěšně. Čeká se na schválení administrátorem.'],
            Response::HTTP_CREATED
        );
    }

    public function approve(ApproveUserRequest $request, int $userId): JsonResponse
    {
        $status = UserStatus::from($request->string('status')->toString());
        $user = $this->auth->approve($userId, $status);

        return response()->json([
            'message' => 'User status updated to '.$user->status->value,
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->auth->logout($request->user());

        return response()->json(['message' => 'Logged out successfully']);
    }
}
