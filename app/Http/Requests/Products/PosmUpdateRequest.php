<?php

namespace App\Http\Requests\Products;

class PosmUpdateRequest extends PosmCreateRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'bitrix_posm_id' => 'nullable|integer|min:1|unique:posms,bitrix_posm_id,' . $this->route('posm')
        ]);
    }

}
