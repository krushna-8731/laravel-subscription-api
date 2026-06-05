<?php

namespace App\Repositories;

use App\Models\Subscription;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use Illuminate\Support\Collection;

class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function getAllSubscriptions(): Collection
    {
        return Subscription::all();
    }

    public function getSubscriptionById(int $id): ?Subscription
    {
        return Subscription::find($id);
    }

    public function createSubscription(array $data): Subscription
    {
        return Subscription::create($data);
    }

    public function updateSubscription(int $id, array $data): bool
    {
        $subscription = Subscription::find($id);

        if (!$subscription) {
            return false;
        }

        return $subscription->update($data);
    }

    public function deleteSubscription(int $id): bool
    {
        $subscription = Subscription::find($id);

        if (!$subscription) {
            return false;
        }

        return $subscription->delete();
    }
}
