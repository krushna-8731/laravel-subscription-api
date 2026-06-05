<?php

namespace App\Repositories\Interfaces;

use App\Models\Subscription;
use Illuminate\Support\Collection;

interface SubscriptionRepositoryInterface
{
    public function getAllSubscriptions(): Collection;

    public function getSubscriptionById(int $id): ?Subscription;

    public function createSubscription(array $data): Subscription;

    public function updateSubscription(int $id, array $data): bool;

    public function deleteSubscription(int $id): bool;
}
