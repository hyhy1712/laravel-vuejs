<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class ProductGroupCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:100',
            'code' => 'min:1|max:20|unique:product_group,code',
            'bitrix_id' => 'nullable|string|min:1|max:20',
        ];
    }
}
