<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class VerifyPaymentRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'order_id' => 'required|exists:orders,id'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'razorpay_payment_id.required' => 'Payment ID is required.',
            'razorpay_order_id.required' => 'Order ID is required.',
            'razorpay_signature.required' => 'Payment signature is required.',
            'order_id.required' => 'Order ID is required.',
            'order_id.exists' => 'Invalid order.'
        ];
    }
}
