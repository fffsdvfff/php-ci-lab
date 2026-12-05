<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    #[OA\Post(
        path: '/register',
        summary: 'Реєстрація нового студента',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    'name', 'email', 'password',
                    'password_confirmation', 'group_id',
                ],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'API Student'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'api.student@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'Test123456'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'Test123456'),
                    new OA\Property(property: 'group_id', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Користувача зареєстровано'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->registerStudent(
            $request->validated()
        );

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    #[OA\Post(
        path: '/login',
        summary: 'Автентифікація та отримання Bearer-токена',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Успішний вхід та отримання токена'),
            new OA\Response(response: 422, description: 'Невірні облікові дані'),
        ]
    )]
    public function login(LoginRequest $request): JsonResponse
    {
        $user = $this->authService->authenticate(
            $request->validated()
        );

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['Невірний email або пароль.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    #[OA\Post(
        path: '/logout',
        summary: 'Вихід із системи та видалення токена',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Вихід виконано успішно'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Вихід виконано успішно.',
        ]);
    }
}
