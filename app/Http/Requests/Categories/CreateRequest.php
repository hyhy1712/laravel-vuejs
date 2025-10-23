<?php

namespace App\Http\Requests\Categories;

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
            'code' => 'required|string|min:1|max:20|unique:categories,code',
            'bitrix_category_id' => 'nullable|numeric|min:1',
            'bitrix_category_name' => 'nullable|string|min:1|max:100',
            'product_name_sms' => 'nullable|string|min:1|max:100',
            'accept_code_license' => 'nullable|string|min:1|max:100',
            'type_number_license' => 'nullable|numeric|min:1',
            'product' => 'required',
            'type' => 'required',
            'is_show_pdf' => 'required|numeric',
            'status' => 'nullable|boolean',
        ];
    }
}
