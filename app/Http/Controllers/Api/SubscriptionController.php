<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionResource;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;

class SubscriptionController extends Controller
{
    public function __construct(
        private readonly SubscriptionRepositoryInterface $subRepo
    ) {}

    /**
     * GET /api/subscriptions
     * Return all available subscription plans.
     */
    public function index()
    {
        $subscriptions = $this->subRepo->getAllSubscriptions();

        return response()->json([
            'status'  => true,
            'message' => 'Subscription plans retrieved successfully.',
            'data'    => SubscriptionResource::collection($subscriptions),
        ]);
    }
}
