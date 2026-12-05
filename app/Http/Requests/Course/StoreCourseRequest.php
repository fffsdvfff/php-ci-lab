<?php

declare(strict_types=1);

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;php artisan make:class Services/AssignmentService


class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['nullable', 'string'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'groups' => ['required', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ];
    }
}
