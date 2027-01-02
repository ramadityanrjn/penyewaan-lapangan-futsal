<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Field;
use App\Models\FieldMaintenance;
use App\Models\Payment;
use App\Models\Refund;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Dashboard extends Component
{
    private const ACTIVE = ['confirmed', 'checked_in', 'awaiting_settlement', 'completed'];

    public function render()
    {
        Booking::releaseExpired();
        Booking::closeFinished();

        $todayPayments = Payment::where('status', 'paid')->whereDate('paid_at', today())->get();
        $todayRefund = (int) Refund::done(today(), today())->sum('amount');

        $unpaid = Booking::whereIn('status', self::ACTIVE)
            ->withSum(['payments as paid_total' => fn ($q) => $q->where('status', 'paid')], 'amount')
            ->get()
            ->sum(fn ($b) => max(0, $b->total_price - (int) $b->paid_total));

        // grafik pendapatan 7 hari terakhir
        $chart = collect(range(6, 0))->map(function ($i) {
            $day = today()->subDays($i);
            $masuk = Payment::where('status', 'paid')->whereDate('paid_at', $day)->sum('amount');
            $keluar = Refund::done($day, $day)->sum('amount');

            return [
                'label' => $day->format('d/m'),
                'total' => max(0, (int) ($masuk - $keluar)),
            ];
        });

        // jam terbanyak dipesan bulan ini
        $popular = Booking::with('field')->whereIn('status', self::ACTIVE)
            ->whereDate('play_date', '>=', today()->startOfMonth())
            ->whereDate('play_date', '<=', today()->endOfMonth())
            ->get()
            ->groupBy(fn ($b) => $b->field->fields_name)
            ->map(fn ($items) => $items->sum(fn ($b) => (int) $b->end_time - (int) $b->start_time))
            ->sortDesc();

        return view('livewire.admin.dashboard', [
            'schedule' => Booking::with(['user', 'field'])->whereIn('status', self::ACTIVE)
                ->whereDate('play_date', today())->orderBy('start_time')->get(),
            'online' => $todayPayments->whereNull('received_by')->sum('amount') - $todayRefund,
            'cashier' => $todayPayments->whereNotNull('received_by')->sum('amount'),
            'unpaid' => $unpaid,
            'occupancy' => $this->occupancy(),
            'waiting' => Booking::where('status', 'pending_payment')->count(),
            'toSettle' => Booking::where('status', 'awaiting_settlement')->count(),
            'chart' => $chart,
            'max' => max(1, $chart->max('total')),
            'popular' => $popular,
        ]);
    }

    private function occupancy(): int
    {
        $fieldIds = Field::where('is_active', true)->pluck('id');

        $booked = BookingSlot::whereIn('field_id', $fieldIds)->whereDate('play_date', today())
            ->whereIn('booking_id', Booking::whereIn('status', self::ACTIVE)->select('id'))->count();

        $closed = [];

        foreach (FieldMaintenance::whereIn('field_id', $fieldIds)->get() as $closure) {
            foreach (range(8, 21) as $hour) {
                $start = Carbon::today()->setTime($hour, 0);

                if ($closure->starts_at < $start->copy()->addHour() && $closure->ends_at > $start) {
                    $closed["{$closure->field_id}-$hour"] = true;
                }
            }
        }

        $capacity = $fieldIds->count() * 14 - count($closed);

        return $capacity > 0 ? (int) round($booked / $capacity * 100) : 0;
    }
}
