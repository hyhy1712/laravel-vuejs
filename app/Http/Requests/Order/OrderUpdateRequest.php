<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "customer_name" => "required|string|min:1|max:200",
            'phone' => ['nullable', 'digits_between:1,200'],
            "child_name" => "nullable|string|min:1|max:255",
            'receiver_phone' => ['nullable', 'digits_between:1,200'],
            'province_id' => 'required|integer',
            'district_id' => 'required|integer',
            'address' => 'required|string|min:1|max:500',
            'order_date' => 'required|date',
            'status' => 'required|integer',
            "ship_code" => "nullable|string|min:1|max:200",
            "reference_code" => "nullable|string|min:1|max:200",
            'user_id' => 'required|integer|exists:users,id',
            'user_care_id' => 'nullable|integer|exists:users,id',
            'payment_method' => 'required|integer',
            'price' => ['nullable', 'numeric', 'regex:/^\d{1,18}$/'],
            'price_discount' => ['required', 'numeric', 'regex:/^\d{1,18}$/'],
            'total_payment' => ['nullable', 'numeric', 'regex:/^\d{1,18}$/'],
            'fot_id' => 'required|integer',
        ];
    }
}
