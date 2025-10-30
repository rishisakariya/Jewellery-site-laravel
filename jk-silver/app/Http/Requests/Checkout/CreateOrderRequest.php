<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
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
            'customer_name' => 'required|string|min:2|max:255|regex:/^[a-zA-Z\s]+$/',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|regex:/^[6-9]\d{9}$/|digits:10',
            'shipping_address' => 'required|string|min:10|max:500',
            'city' => 'required|string|min:2|max:100|regex:/^[a-zA-Z\s]+$/',
            'state' => 'required|string|min:2|max:100|regex:/^[a-zA-Z\s]+$/',
            'pincode' => 'required|string|digits:6|regex:/^[1-9][0-9]{5}$/',
            'payment_method' => 'required|in:razorpay',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Full name is required.',
            'customer_name.regex' => 'Name should only contain letters and spaces.',
            'customer_name.min' => 'Name must be at least 2 characters.',
            'customer_email.required' => 'Email address is required.',
            'customer_email.email' => 'Please enter a valid email address.',
            'customer_phone.required' => 'Phone number is required.',
            'customer_phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'customer_phone.digits' => 'Phone number must be exactly 10 digits.',
            'shipping_address.required' => 'Shipping address is required.',
            'shipping_address.min' => 'Address must be at least 10 characters long.',
            'shipping_address.max' => 'Address cannot exceed 500 characters.',
            'city.required' => 'City is required.',
            'city.regex' => 'City name should only contain letters and spaces.',
            'city.min' => 'City name must be at least 2 characters.',
            'state.required' => 'State is required.',
            'state.regex' => 'State name should only contain letters and spaces.',
            'state.min' => 'State name must be at least 2 characters.',
            'pincode.required' => 'Pincode is required.',
            'pincode.digits' => 'Pincode must be exactly 6 digits.',
            'pincode.regex' => 'Please enter a valid Indian pincode.',
            'payment_method.required' => 'Please select a payment method.',
        ];
    }
}
