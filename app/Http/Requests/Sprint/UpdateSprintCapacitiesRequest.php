<?php

namespace App\Http\Requests\Sprint;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSprintCapacitiesRequest extends FormRequest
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
            'capacities' => ['required', 'array', 'min:1'],
            'capacities.*.user_id' => ['required', 'integer', 'exists:users,id'],
            'capacities.*.capacity_hours' => ['required', 'integer', 'min:0'],
        ];
    }
}
