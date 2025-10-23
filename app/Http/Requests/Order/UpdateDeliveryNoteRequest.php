<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeliveryNoteRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'phone' => ['required', 'regex:/^0[0-9]{9}$/'],
            'address' => 'required|string|max:200',
            'status' => 'required|integer',
            'payment_method' => 'required|integer',
            'shipping_carrier' => 'required|integer',
            'province_id' => 'required|integer|min:1',
            'district_id' => 'required|integer|min:1',
        ];
    }
}
