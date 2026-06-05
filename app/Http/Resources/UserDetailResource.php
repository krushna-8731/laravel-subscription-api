<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $latestPayment = $this->payments->sortByDesc('payment_date')->first();

        return [
            'id'                   => $this->id,
            'name'                 => $this->name,
            'email'                => $this->email,
            'phone_number'         => $this->phone_number,
            'dob'                  => $this->dob,
            'gender'               => $this->gender,
            'emp_type'             => $this->emp_type,
            'created_at'           => $this->created_at?->toDateTimeString(),
            'latest_subscription'  => $latestPayment
                ? new SubscriptionResource($latestPayment->subscription)
                : null,
            'latest_payment'       => $latestPayment
                ? new PaymentResource($latestPayment)
                : null,
        ];
    }
}
