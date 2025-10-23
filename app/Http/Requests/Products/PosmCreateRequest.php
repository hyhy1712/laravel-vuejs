<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class PosmCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:100',
            'bitrix_posm_id' => 'min:1|max:20|unique:posms,bitrix_posm_id',
        ];
    }
}
