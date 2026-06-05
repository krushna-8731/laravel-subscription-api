<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PurchaseSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'         => 'required|integer|exists:users,id',
            'subscription_id' => 'required|integer|exists:subscriptions,id',
            'amount'          => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required'         => 'User ID is required.',
            'user_id.exists'           => 'User not found.',
            'subscription_id.required' => 'Subscription ID is required.',
            'subscription_id.exists'   => 'Subscription plan not found.',
            'amount.required'          => 'Payment amount is required.',
            'amount.numeric'           => 'Payment amount must be a number.',
            'amount.min'               => 'Payment amount must be greater than or equal to 0.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
