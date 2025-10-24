<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $cart = $this->route('cart');
        return auth()->check() && $cart->user_id === auth()->id();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $cart = $this->route('cart');
        
        return [
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . ($cart && $cart->product ? $cart->product->stock : 1)
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        $cart = $this->route('cart');
        
        return [
            'quantity.required' => 'Quantity is required.',
            'quantity.integer' => 'Quantity must be a number.',
            'quantity.min' => 'Quantity must be at least 1.',
            'quantity.max' => 'Only ' . ($cart && $cart->product ? $cart->product->stock : 0) . ' items available in stock.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    protected function failedAuthorization()
    {
        abort(403, 'Unauthorized action.');
    }
}
