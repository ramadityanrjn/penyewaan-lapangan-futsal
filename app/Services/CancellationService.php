<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancellationService
{
    public function cancel(int $id, bool $byVenue = false): void
    {
        DB::transaction(function () use ($id, $byVenue) {
            $booking = Booking::lockForUpdate()->findOrFail($id);

            $allowed = $byVenue
                ? in_array($booking->status, ['pending_payment', 'confirmed']) && $this->endsAt($booking)->isFuture()
                : $booking->canBeCancelled();

            if (! $allowed) {
                $this->fail('Booking ini sudah tidak bisa dibatalkan.');
            }

            $penalty = $byVenue ? 0 : intdiv($booking->dp_amount * 25, 100);
            $this->close($booking, 'cancelled', $penalty);
        });
    }

    public function noShow(int $id): void
    {
        DB::transaction(function () use ($id) {
            $booking = Booking::lockForUpdate()->findOrFail($id);

            if ($booking->status !== 'confirmed' || $this->endsAt($booking)->isFuture()) {
                $this->fail('No show hanya untuk booking yang jam mainnya sudah lewat.');
            }

            $this->close($booking, 'no_show', $booking->dp_amount);
        });
    }

    private function close(Booking $booking, string $status, int $penalty): void
    {
        $amount = max(0, $booking->paidAmount() - $penalty);

        $booking->update([
            'status' => $status,
            'cancelled_at' => $status === 'cancelled' ? now() : null,
        ]);
        $booking->slots()->delete();
        $booking->payments()->where('status', 'pending')->update(['status' => 'failed']);

        if ($amount > 0) {
            $booking->refund()->create([
                'payment_id' => $booking->payments()->where('status', 'paid')->value('id'),
                'amount' => $amount,
            ]);
        }
    }

    private function endsAt(Booking $booking)
    {
        return $booking->play_date->copy()->setTimeFromTimeString($booking->end_time);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['cancel' => $message]);
    }
}