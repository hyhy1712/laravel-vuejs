<?php

namespace App\Http\Requests\Products;

class ProductGroupUpdateRequest extends ProductGroupCreateRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'code' => 'required|string|min:1|max:20|unique:product_group,code,' . $this->route('product_group'),
        ]);
    }

}
