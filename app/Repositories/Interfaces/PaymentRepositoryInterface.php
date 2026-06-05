<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use App\Models\Payment;

interface PaymentRepositoryInterface
{
    /**
     * Get all payments
     */
    public function getAllPayments(): Collection;

    /**
     * Get payment by ID
     */
    public function getPaymentById(int $id): ?Payment;

    /**
     * Get payments by user ID
     */
    public function getPaymentsByUserId(int $userId): Collection;

    /**
     * Create new payment (subscription purchase)
     */
    public function createPayment(array $data): Payment;

    /**
     * Update payment status (success / failed / pending)
     */
    public function updatePaymentStatus(int $id, string $status): bool;

    /**
     * Get latest payment of user
     */
    public function getLatestPaymentByUserId(int $userId): ?Payment;
}