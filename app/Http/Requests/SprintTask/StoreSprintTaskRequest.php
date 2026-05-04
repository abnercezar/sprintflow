<?php

namespace App\Http\Requests\SprintTask;

use Illuminate\Foundation\Http\FormRequest;

class StoreSprintTaskRequest extends FormRequest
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
            'sprint_id' => ['required', 'integer', 'exists:sprints,id'],
            'task_id' => ['required', 'integer', 'exists:tasks,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'hours' => ['required', 'integer', 'min:1'],
            'is_herdado' => ['sometimes', 'boolean'],
            'is_extra' => ['sometimes', 'boolean'],
        ];
    }
}
