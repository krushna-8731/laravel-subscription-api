<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\SubscriptionResource;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\PaymentRepositoryInterface;

class DashboardController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepo,
        private readonly PaymentRepositoryInterface $paymentRepo
    ) {}

    /**
     * GET /api/dashboard/{user_id}
     * Return user dashboard summary.
     */
    public function show(int $user_id)
    {
        $user = $this->userRepo->getUserById($user_id);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found.',
            ], 404);
        }

        $latestPayment    = $this->paymentRepo->getLatestPaymentByUserId($user_id);
        $allPayments      = $this->paymentRepo->getPaymentsByUserId($user_id);
        $totalPaid        = $allPayments->sum('amount');
        $totalSubscriptions = $allPayments->count();

        return response()->json([
            'status'  => true,
            'message' => 'Dashboard data retrieved successfully.',
            'data'    => [
                'user_details'        => new UserResource($user),
                'active_plan'         => $latestPayment?->subscription
                    ? new SubscriptionResource($latestPayment->subscription)
                    : null,
                'total_subscriptions' => $totalSubscriptions,
                'total_payments'      => (float) $totalPaid,
                'last_payment_date'   => $latestPayment?->payment_date ?? null,
            ],
        ]);
    }
}
