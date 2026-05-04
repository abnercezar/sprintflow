<?php

namespace App\Http\Requests\SprintTask;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSprintTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'task_id' => ['sometimes', 'integer', 'exists:tasks,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'hours' => ['sometimes', 'integer', 'min:1'],
            'is_herdado' => ['sometimes', 'boolean'],
            'is_extra' => ['sometimes', 'boolean'],
        ];
    }
}
