<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseSubscriptionRequest;
use App\Http\Resources\PaymentResource;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepo,
        private readonly SubscriptionRepositoryInterface $subRepo
    ) {}

    /**
     * POST /api/subscriptions/purchase
     * Purchase a subscription plan for a user.
     */
    public function purchase(PurchaseSubscriptionRequest $request)
    {
        $subscription = $this->subRepo->getSubscriptionById($request->subscription_id);

        $payment = DB::transaction(function () use ($request, $subscription) {
            return $this->paymentRepo->createPayment([
                'user_id'         => $request->user_id,
                'subscription_id' => $request->subscription_id,
                'amount'          => $request->amount,
                'payment_date'    => now()->toDateString(),
                'payment_status'  => 'success',
            ]);
        });

        $payment->load('subscription');

        return response()->json([
            'status'  => true,
            'message' => 'Subscription purchased successfully.',
            'data'    => new PaymentResource($payment),
        ], 201);
    }
}
