<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:512',
            'is_active' => 'nullable|boolean',
            'type' => 'required|numeric|min:1',
            'price' => [
                'required',
                'regex:/^\d{1,20}(\.\d{1,4})?$/', // tối đa 20 chữ số nguyên + tối đa 4 số lẻ
                'numeric',
                'max:100000000000000000000'
            ],
            'day' => [
                'required',
                'regex:/^\d{1,10}(\.\d{1,4})?$/',
                'numeric'
            ],
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date'
        ];
    }
}
