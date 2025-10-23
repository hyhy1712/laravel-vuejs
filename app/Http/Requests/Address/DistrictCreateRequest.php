<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;
class DistrictCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:100',
            'type' => 'required|string|min:1|max:20|unique:district,type',
            'province_id' => 'required|integer|min:1|exists:province,id',
        ];
    }
}
