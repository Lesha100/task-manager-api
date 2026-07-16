<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'due_date' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'priority' => [
                'sometimes',
                new Enum(TaskPriority::class),
            ],

            'status' => [
                'sometimes',
                new Enum(TaskStatus::class),
            ],

            'category' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }
}
