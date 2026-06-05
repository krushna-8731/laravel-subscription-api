<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\UserDetailResource;
use App\Http\Resources\UserSubscriptionHistoryResource;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepo
    ) {}

    /**
     * GET /api/users
     * Return paginated list of all users.
     */
    public function index()
    {
        $users = $this->userRepo->getAllUsers(10);

        return response()->json([
            'status'  => true,
            'message' => 'Users retrieved successfully.',
            'data'    => UserResource::collection($users->items()),
            'meta'    => [
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
                'per_page'     => $users->perPage(),
                'total'        => $users->total(),
            ],
        ]);
    }

    /**
     * GET /api/users/{id}
     * Return user details with latest subscription and payment.
     */
    public function show(int $id)
    {
        $user = $this->userRepo->getUserWithDetails($id);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found.',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'User details retrieved successfully.',
            'data'    => new UserDetailResource($user),
        ]);
    }

    /**
     * GET /api/users/{id}/subscriptions
     * Return subscription history for a user.
     */
    public function subscriptionHistory(int $id)
    {
        $user = $this->userRepo->getUserById($id);

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found.',
            ], 404);
        }

        $history = $this->userRepo->getUserSubscriptionHistory($id);

        return response()->json([
            'status'  => true,
            'message' => 'Subscription history retrieved successfully.',
            'data'    => UserSubscriptionHistoryResource::collection($history),
        ]);
    }
}
