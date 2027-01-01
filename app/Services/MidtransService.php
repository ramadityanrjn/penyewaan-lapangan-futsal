<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MidtransService
{
    public function checkoutUrl(Booking $booking): string
    {
        if ($booking->status !== 'pending_payment' || $booking->expires_at->isPast()) {
            $this->fail('Batas waktu pembayaran sudah habis.');
        }

        $existing = $booking->payments()->where('status', 'pending')->first();

        if ($existing?->checkout_url) {
            return $existing->checkout_url;
        }

        $amount = $booking->payment_option === 'full' ? $booking->total_price : $booking->dp_amount;

        $response = Http::withBasicAuth((string) config('midtrans.server_key'), '')
            ->acceptJson()
            ->post(config('midtrans.snap_url'), [
                'transaction_details' => ['order_id' => $booking->code, 'gross_amount' => (int) $amount],
                'customer_details' => [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->phone,
                ],
                'enabled_payments' => ['other_qris', 'gopay', 'bca_va', 'bni_va', 'bri_va', 'permata_va'],
                'expiry' => [
                    'start_time' => now()->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => max(1, (int) now()->diffInMinutes($booking->expires_at)),
                ],
                'callbacks' => ['finish' => route('bookings.index')],
            ]);

        if ($response->failed()) {
            report(new \RuntimeException('Midtrans: ' . $response->body()));
            $this->fail('Pembayaran belum bisa diproses, coba lagi.');
        }

        $booking->payments()->create([
            'type' => $booking->payment_option,
            'amount' => $amount,
            'gateway_ref' => $booking->code,
            'checkout_url' => $response->json('redirect_url'),
        ]);

        return $response->json('redirect_url');
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['payment' => $message]);
    }
}
