<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\FieldMaintenance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummySeeder extends Seeder
{
    private $customers;
    private $admin;

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command->error('DummySeeder hanya untuk lingkungan local.');
            return;
        }

        // hapus dummy lama agar aman dijalankan berulang
        Booking::where('code', 'like', 'DM%')->delete();
        FieldMaintenance::where('reason', 'like', '[Dummy]%')->delete();

        $this->customers = collect(['Andi', 'Budi', 'Citra', 'Dewi', 'Eka'])->map(function ($name, $i) {
            $user = User::firstOrNew(['email' => strtolower($name) . '@futsal.test']);
            $user->forceFill([
                'name' => $name,
                'phone' => '08120000000' . $i,
                'password' => 'password',
                'role' => 'customer',
                'email_verified_at' => now(),
            ])->save();

            return $user;
        });

        $this->admin = User::where('role', 'admin')->firstOrFail();
        $fields = Field::where('is_active', true)->orderBy('id')->get();

        mt_srand(2027); // pola acak yang konsisten

        // 14 hari ke belakang
        foreach (range(14, 1) as $ago) {
            foreach ($fields as $field) {
                foreach ([9, 13, 16, 19] as $hour) {
                    if (mt_rand(1, 100) > 30) {
                        continue;
                    }

                    $statuses = ['completed', 'completed', 'completed', 'completed', 'completed',
                        'awaiting_settlement', 'no_show', 'cancelled', 'expired'];

                    $this->booking($field, today()->subDays($ago), $hour, mt_rand(1, 2),
                        $statuses[mt_rand(0, count($statuses) - 1)]);
                }
            }
        }

        // hari ini: status mengikuti jam sekarang
        foreach ($fields as $index => $field) {
            foreach ([8, 12, 16, 20] as $base) {
                $hour = $base + ($index % 2);
                $start = today()->setTime($hour, 0);
                $end = $start->copy()->addHour();

                $status = match (true) {
                    $end->isPast() => $index % 2 ? 'awaiting_settlement' : 'completed',
                    $start->isPast() => 'checked_in',
                    default => 'confirmed',
                };

                $this->booking($field, today(), $hour, 1, $status);
            }
        }

        // 7 hari ke depan
        foreach (range(1, 7) as $ahead) {
            foreach ($fields as $index => $field) {
                if (($ahead + $index) % 3 === 0) {
                    $this->booking($field, today()->addDays($ahead), 15 + $index, 2, 'confirmed');
                }
            }

            $this->booking($fields->first(), today()->addDays($ahead), 10, 1,
                $ahead <= 2 ? 'pending_payment' : 'confirmed');
        }

        FieldMaintenance::create([
            'field_id' => $fields->last()->id,
            'starts_at' => today()->addDays(10)->setTime(8, 0),
            'ends_at' => today()->addDays(10)->setTime(12, 0),
            'reason' => '[Dummy] Perbaikan rumput',
            'created_by' => $this->admin->id,
        ]);
    }

    private function booking($field, $date, int $hour, int $duration, string $status): void
    {
        $hours = range($hour, $hour + $duration - 1);
        $usesSlot = ! in_array($status, ['cancelled', 'expired']);

        $taken = BookingSlot::where('field_id', $field->id)
            ->whereDate('play_date', $date)
            ->whereIn('start_time', array_map(fn ($h) => sprintf('%02d:00:00', $h), $hours))
            ->exists();

        if (max($hours) > 21 || ($usesSlot && $taken)) {
            return;
        }

        $walkIn = mt_rand(1, 100) <= 15 && in_array($status, ['confirmed', 'checked_in', 'completed']);
        // belum lunas dan no show selalu berasal dari DP
        $option = in_array($status, ['awaiting_settlement', 'no_show']) || mt_rand(1, 100) <= 60 ? 'dp' : 'full';
        $total = $field->price_per_hour * $duration;
        $created = $date->copy()->subDays(2)->setTime(10, 0)->min(now());

        $booking = Booking::create([
            'code' => 'DM' . Str::upper(Str::random(10)),
            'user_id' => $walkIn ? null : $this->customers[mt_rand(0, 4)]->id,
            'guest_name' => $walkIn ? 'Tamu ' . mt_rand(1, 50) : null,
            'guest_phone' => $walkIn ? '081300000000' : null,
            'source' => $walkIn ? 'walk_in' : 'online',
            'field_id' => $field->id,
            'play_date' => $date->toDateString(),
            'start_time' => sprintf('%02d:00:00', $hour),
            'end_time' => sprintf('%02d:00:00', $hour + $duration),
            'price_per_hour' => $field->price_per_hour,
            'total_price' => $total,
            'payment_option' => $option,
            'dp_amount' => intdiv($total, 2),
            'status' => $status,
            'expires_at' => $status === 'pending_payment' ? now()->addHour() : $created->copy()->addHour(),
            'checked_in_at' => in_array($status, ['checked_in', 'awaiting_settlement', 'completed'])
                ? $date->copy()->setTime($hour, 0)->min(now()) : null,
            'cancelled_at' => $status === 'cancelled' ? $created : null,
            'created_at' => $created,
        ]);

        if ($usesSlot) {
            foreach ($hours as $h) {
                $booking->slots()->create([
                    'field_id' => $field->id,
                    'play_date' => $date->toDateString(),
                    'start_time' => sprintf('%02d:00:00', $h),
                ]);
            }
        }

        if ($status === 'pending_payment') {
            return;
        }

        $first = $option === 'full' ? $total : intdiv($total, 2);

        $booking->payments()->create([
            'type' => $option,
            'method' => mt_rand(0, 1) ? 'qris' : 'transfer',
            'amount' => $first,
            'status' => $status === 'expired' ? 'failed' : 'paid',
            'paid_at' => $status === 'expired' ? null : $created,
            'received_by' => $walkIn ? $this->admin->id : null,
            'created_at' => $created,
        ]);

        // pelunasan sisa DP di kasir
        if ($status === 'completed' && $option === 'dp') {
            $paidAt = $date->copy()->setTime($hour, 0)->min(now());

            $booking->payments()->create([
                'type' => 'settlement',
                'method' => ['cash', 'qris', 'transfer'][mt_rand(0, 2)],
                'amount' => $total - $first,
                'status' => 'paid',
                'paid_at' => $paidAt,
                'received_by' => $this->admin->id,
                'created_at' => $paidAt,
            ]);
        }
    }
}