<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\FieldMaintenance;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Collection;

class BookingService
{
    public const OPEN_HOUR = 8;
    public const CLOSE_HOUR = 22;
    public const MAX_HOURS = 3;
    public const MAX_DAYS = 30;

    // hasil: [jam mulai => tersedia atau tidak]
    public function slots(Field $field, string $date): array {
        $taken = BookingSlot::where('field_id', $field->id)
            ->whereDate('play_date', $date)
            ->pluck('start_time')
            ->map(fn ($time) => (int) substr($time, 0, 2))
            ->all();

        $closures = FieldMaintenance::where('field_id', $field->id)
            ->where('starts_at', '<', "$date 22:00:00")
            ->where('ends_at', '>', "$date 08:00:00")
            ->get();

        $slots = [];

        for ($hour = self::OPEN_HOUR; $hour < self::CLOSE_HOUR; $hour++) {
            $start = Carbon::parse($date)->setTime($hour, 0);
            $end = $start->copy()->addHour();

            $slots[$hour] = $start->isFuture()
                && ! in_array($hour, $taken)
                && ! $closures->contains(fn ($c) => $c->starts_at < $end && $c->ends_at > $start);
        }

        return $slots;
    }

    public function create(User $user, Field $field, string $date, array $hours, string $option): Booking {
        Booking::releaseExpired();

        $hours = collect($hours)->map(fn ($h) => (int) $h)->unique()->sort()->values();

        if ($hours->isEmpty() || $hours->count() > self::MAX_HOURS
            || $hours->last() - $hours->first() !== $hours->count() - 1) {
            $this->fail('Pilih 1 sampai 3 jam yang berurutan.');
        }

        $slots = $this->slots($field, $date);

        if (! $field->is_active || $hours->contains(fn ($h) => empty($slots[$h]))) {
            $this->fail('Jam yang dipilih tidak tersedia.');
        }

        $price = (int) $field->price_per_hour;
        $total = $price * $hours->count();
        $start = Carbon::parse($date)->setTime($hours->first(), 0);

        try {
            return DB::transaction(function () use ($user, $field, $date, $hours, $option, $price, $total, $start) {
                $booking = Booking::create([
                    'code' => 'BK' . now()->format('ymd') . Str::upper(Str::random(6)),
                    'user_id' => $user->id,
                    'source' => 'online',
                    'field_id' => $field->id,
                    'play_date' => $date,
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => sprintf('%02d:00:00', $hours->last() + 1),
                    'price_per_hour' => $price,
                    'total_price' => $total,
                    'payment_option' => $option,
                    'dp_amount' => intdiv($total, 2),
                    'status' => 'pending_payment',
                    'expires_at' => now()->addHour()->min($start),
                ]);

                foreach ($hours as $hour) {
                    $booking->slots()->create([
                        'field_id' => $field->id,
                        'play_date' => $date,
                        'start_time' => sprintf('%02d:00:00', $hour),
                    ]);
                }

                return $booking;
            });
        } catch (UniqueConstraintViolationException) {
            $this->fail('Jam tersebut baru saja dipesan orang lain.');
        }
    }

    private function fail(string $message): never {
        throw ValidationException::withMessages(['hours' => $message]);
    }

    public function schedule(Field $field, string $date): array
    {
        $taken = BookingSlot::where('field_id', $field->id)->whereDate('play_date', $date)
            ->pluck('start_time')->map(fn ($t) => (int) substr($t, 0, 2))->all();

        $closures = FieldMaintenance::where('field_id', $field->id)
            ->where('starts_at', '<', "$date 22:00:00")
            ->where('ends_at', '>', "$date 08:00:00")->get();

        $result = [];

        foreach (range(8, 21) as $hour) {
            $start = Carbon::parse($date)->setTime($hour, 0);
            $end = $start->copy()->addHour();

            $result[$hour] = match (true) {
                $start->isPast() => 'past',
                in_array($hour, $taken) => 'booked',
                $closures->contains(fn ($c) => $c->starts_at < $end && $c->ends_at > $start) => 'closed',
                default => 'available',
            };
        }

        return $result;
    }
}

