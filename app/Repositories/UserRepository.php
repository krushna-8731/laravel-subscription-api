<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function getAllUsers(int $perPage = 10): LengthAwarePaginator
    {
        return User::paginate($perPage);
    }

    public function getUserById(int $id): ?User
    {
        return User::find($id);
    }

    public function getUserWithDetails(int $id): ?User
    {
        return User::with(['payments.subscription'])->find($id);
    }

    public function getUserSubscriptionHistory(int $id)
    {
        return User::find($id)?->payments()->with('subscription')->get();
    }
}