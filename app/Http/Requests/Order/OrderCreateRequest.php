<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderCreateRequest extends FormRequest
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
            'customer_name'     => ['required','max:200'],
            'phone'             => ['required', 'digits_between:1,200'],
            'receiver_phone'    => ['required', 'digits_between:1,200'],
            'province_id'       => ['required', 'exists:province,id'],
            'district_id'       => ['required', 'exists:district,id'],
            'address'           => ['required', 'string', 'max:255'],
            'note_tele'         => ['nullable', 'string', 'max:500'],
            'note'              => ['nullable', 'string', 'max:500'],
            'note_cp'           => ['nullable', 'string', 'max:500'],
            'package_id'        => ['required', 'exists:package,id'],
            'campaign_id'       => ['required', 'exists:campaign,id'],
            'order_date'        => ['required', 'date', 'after_or_equal:today'],
            'user_id'           => ['required', 'exists:users,id'],
            'payment_method'    => ['required', 'in:1,2,3'], // 1-Tiền mặt, 2-Chuyển khoản, 3-Trả góp
            'total_payment'     => ['required', 'numeric', 'min:0'],
            'fot_id'            => ['required', 'in:1,2,3,4,5'], // mapping theo bảng constant
        ];
    }
}
