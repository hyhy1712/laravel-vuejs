<?php

namespace App\Http\Requests\Groups;

use Illuminate\Foundation\Http\FormRequest;
class CreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:100',
            'status' => 'nullable|boolean',
            'business_unit_type' => 'required|numeric|min:1',
            'parent_id' => 'nullable|numeric|min:1|exists:group,id',
            'bitrix_department_id' => [
                'nullable',
                'regex:/^\d{1,10}(\.\d{1,4})?$/',
                'numeric'
            ],
        ];
    }
}
