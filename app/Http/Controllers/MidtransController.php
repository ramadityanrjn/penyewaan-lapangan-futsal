<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Refund;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransController extends Controller
{
    public function notification(Request $request)
    {
        $signature = hash('sha512', $request->input('order_id') . $request->input('status_code')
            . $request->input('gross_amount') . config('midtrans.signature_key'));

        abort_unless(hash_equals($signature, (string) $request->input('signature_key')), 403);

        DB::transaction(function () use ($request) {
            $payment = Payment::where('gateway_ref', $request->input('order_id'))->lockForUpdate()->firstOrFail();

            if ($payment->status === 'paid') {
                return;
            }

            $status = $request->input('transaction_status');
            $success = $status === 'settlement'
                || ($status === 'capture' && $request->input('fraud_status') === 'accept');

            if (! $success) {
                if (in_array($status, ['expire', 'cancel', 'deny'])) {
                    $payment->update(['status' => 'failed']);
                }

                return;
            }

            abort_unless((int) $request->input('gross_amount') === (int) $payment->amount, 422);

            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'method' => in_array($request->input('payment_type'), ['qris', 'gopay']) ? 'qris' : 'transfer',
            ]);

            $booking = $payment->booking()->lockForUpdate()->first();

            if ($booking->status === 'pending_payment') {
                $booking->update(['status' => 'confirmed']);
            } elseif ($booking->status === 'expired') {
                // bayar terlambat: ambil lagi slotnya jika masih kosong
                try {
                    DB::transaction(function () use ($booking) {
                        foreach (range((int) $booking->start_time, (int) $booking->end_time - 1) as $hour) {
                            $booking->slots()->create([
                                'field_id' => $booking->field_id,
                                'play_date' => $booking->play_date->toDateString(),
                                'start_time' => sprintf('%02d:00:00', $hour),
                            ]);
                        }

                        $booking->update(['status' => 'confirmed']);
                    });
                } catch (UniqueConstraintViolationException) {
                    Refund::firstOrCreate(
                        ['booking_id' => $booking->id],
                        ['payment_id' => $payment->id, 'amount' => $payment->amount],
                    );
                }
            }
        });

        return response()->json(['ok' => true]);
    }
}