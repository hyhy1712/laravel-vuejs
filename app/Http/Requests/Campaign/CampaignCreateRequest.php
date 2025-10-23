<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;
class CampaignCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:1|max:100',
            'code' => 'required|string|min:1|max:20|unique:campaign,code',
            'source_type' => 'required|numeric|min:1',
            'type' => 'required|numeric|min:1',
            'status' => 'nullable|boolean',
        ];
    }
}
