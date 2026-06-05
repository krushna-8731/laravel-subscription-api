<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use Illuminate\Support\Collection;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function getAllPayments(): Collection
    {
        return Payment::with(['user', 'subscription'])->get();
    }

    public function getPaymentById(int $id): ?Payment
    {
        return Payment::with(['user', 'subscription'])->find($id);
    }

    public function getPaymentsByUserId(int $userId): Collection
    {
        return Payment::with('subscription')
            ->where('user_id', $userId)
            ->orderBy('payment_date', 'desc')
            ->get();
    }

    public function createPayment(array $data): Payment
    {
        return Payment::create($data);
    }

    public function updatePaymentStatus(int $id, string $status): bool
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return false;
        }

        return $payment->update(['payment_status' => $status]);
    }

    public function getLatestPaymentByUserId(int $userId): ?Payment
    {
        return Payment::with('subscription')
            ->where('user_id', $userId)
            ->latest('payment_date')
            ->first();
    }
}
