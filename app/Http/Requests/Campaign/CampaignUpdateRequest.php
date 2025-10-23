<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\Campaign\CampaignCreateRequest;
class CampaignUpdateRequest extends CampaignCreateRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'code' => 'required|string|min:1|max:20|unique:campaign,code,' . $this->route('campaign'),
        ]);

    }

}
