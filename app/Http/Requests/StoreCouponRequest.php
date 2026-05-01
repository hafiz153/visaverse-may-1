<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCouponRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('coupon');
        return [
            'code' => 'required|string|max:50|unique:coupons,code,' . $id,
            'discount_type' => 'required|string|in:percent,fixed',
            'discount_amount' => 'required|numeric|min:0',
            'expires_at' => 'required|date|after:today',
            'status' => 'required',
            // 'usage_limit' => 'nullable|integer|min:1',
            // 'usage_count' => 'nullable|integer|min:0',
        ];
    }
}
