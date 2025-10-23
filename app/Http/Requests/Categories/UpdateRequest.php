<?php

namespace App\Http\Requests\Categories;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\Categories\CreateRequest as CategoryCreateRequest;
class UpdateRequest extends CategoryCreateRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'code' => 'required|string|min:1|max:20|unique:categories,code,' . $this->route('category'),
        ]);

    }

}
