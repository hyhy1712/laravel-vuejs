<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictUpdateRequest extends DistrictCreateRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'type' => 'required|string|min:1|max:20|unique:district,type,' . $this->route('district'),
        ]);
    }

}
