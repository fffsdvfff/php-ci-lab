<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssignmentResource;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AssignmentInput',
    required: [
        'title', 'description', 'course_id',
        'group_id', 'type_id', 'deadline',
    ],
    properties: [
        new OA\Property(property: 'title', type: 'string', example: 'Swagger Test'),
        new OA\Property(property: 'description', type: 'string', example: 'Тестове завдання'),
        new OA\Property(property: 'course_id', type: 'integer', example: 1),
        new OA\Property(property: 'group_id', type: 'integer', example: 2),
        new OA\Property(property: 'type_id', type: 'integer', example: 1),
        new OA\Property(property: 'deadline', type: 'string', format: 'date-time', example: '2026-12-30T23:59:00'),
    ],
    type: 'object'
)]
class AssignmentApiController extends Controller
{
    #[OA\Get(
        path: '/assignments',
        summary: 'Отримати список навчальних завдань',
        tags: ['Assignments'],
        responses: [
            new OA\Response(response: 200, description: 'Успішне отримання списку'),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Assignment::class);

        $assignments = Assignment::with([
            'course', 'group', 'type',
        ])->orderByDesc('id')->paginate(10);

        return AssignmentResource::collection($assignments);
    }

    #[OA\Get(
        path: '/assignments/{id}',
        summary: 'Переглянути навчальне завдання',
        tags: ['Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Завдання знайдено'),
            new OA\Response(response: 404, description: 'Завдання не знайдено'),
        ]
    )]
    public function show(Assignment $assignment): AssignmentResource
    {
        $this->authorize('view', $assignment);

        return new AssignmentResource(
            $assignment->load(['course', 'group', 'type'])
        );
    }

    #[OA\Post(
        path: '/assignments',
        summary: 'Створити навчальне завдання',
        security: [['bearerAuth' => []]],
        tags: ['Assignments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/AssignmentInput')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Завдання створено'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
            new OA\Response(response: 403, description: 'Доступ заборонено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Assignment::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['required', 'string'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'type_id' => ['required', 'integer', 'exists:assignment_types,id'],
            'deadline' => ['required', 'date'],
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $this->authorize('update', $course);

        $assignment = Assignment::create($validated);

        return (new AssignmentResource(
            $assignment->load(['course', 'group', 'type'])
        ))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/assignments/{id}',
        summary: 'Оновити навчальне завдання',
        security: [['bearerAuth' => []]],
        tags: ['Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/AssignmentInput')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Завдання оновлено'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
            new OA\Response(response: 403, description: 'Доступ заборонено'),
            new OA\Response(response: 404, description: 'Завдання не знайдено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(
        Request $request,
        Assignment $assignment
    ): AssignmentResource {
        $this->authorize('update', $assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['required', 'string'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'type_id' => ['required', 'integer', 'exists:assignment_types,id'],
            'deadline' => ['required', 'date'],
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $this->authorize('update', $course);

        $assignment->update($validated);

        return new AssignmentResource(
            $assignment->load(['course', 'group', 'type'])
        );
    }

    #[OA\Delete(
        path: '/assignments/{id}',
        summary: 'Видалити навчальне завдання',
        security: [['bearerAuth' => []]],
        tags: ['Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Завдання видалено'),
            new OA\Response(response: 401, description: 'Неавтентифікований користувач'),
            new OA\Response(response: 403, description: 'Доступ заборонено'),
            new OA\Response(response: 404, description: 'Завдання не знайдено'),
            new OA\Response(response: 409, description: 'До завдання вже подано роботи'),
        ]
    )]
    public function destroy(Assignment $assignment): JsonResponse
    {
        $this->authorize('delete', $assignment);

        if ($assignment->submissions()->exists()) {
            return response()->json([
                'message' => 'Неможливо видалити завдання, до якого вже подано роботи.',
            ], 409);
        }

        $assignment->delete();

        return response()->json([
            'message' => 'Завдання успішно видалено.',
        ]);
    }
}
