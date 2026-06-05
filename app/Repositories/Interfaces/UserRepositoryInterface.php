<?php

namespace App\Repositories\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Get all users (paginated)
     */
    public function getAllUsers(int $perPage = 10): LengthAwarePaginator;

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User;

    /**
     * Get user with latest payment + subscription
     */
    public function getUserWithDetails(int $id): ?User;

    /**
     * Get user subscription history
     */
    public function getUserSubscriptionHistory(int $id);
}