<?php

namespace App\Http\Requests\Admin;

use App\Models\Division;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DivisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $division = $this->route('division');
        $divisionId = $division instanceof Division ? $division->id : $division;

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique(Division::class, 'code')->ignore($divisionId),
            ],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
