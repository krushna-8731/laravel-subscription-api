<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserSubscriptionHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'plan_name'      => $this->subscription?->plan_name,
            'plan_price'     => $this->subscription?->plan_price,
            'payment_amount' => $this->amount,
            'payment_date'   => $this->payment_date,
            'payment_status' => $this->payment_status,
        ];
    }
}
