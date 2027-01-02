<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Payment;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Refund;

#[Layout('components.layouts.admin')]
class Reports extends Component
{
    public string $from = '';
    public string $to = '';

    public function mount(): void
    {
        $this->from = today()->startOfMonth()->toDateString();
        $this->to = today()->toDateString();
    }

    private function payments()
    {
        return Payment::with('booking.field')->where('status', 'paid')
            ->whereDate('paid_at', '>=', $this->from)
            ->whereDate('paid_at', '<=', $this->to)
            ->orderBy('paid_at')->get();
    }

    public function export()
    {
        $this->validate(['from' => ['required', 'date'], 'to' => ['required', 'date', 'after_or_equal:from']]);
        $payments = $this->payments();
        $refunds = $this->refunds();

       return response()->streamDownload(function () use ($payments, $refunds) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Tanggal', 'Kode', 'Lapangan', 'Metode', 'Jumlah']);

            foreach ($payments as $p) {
                fputcsv($file, [$p->paid_at->format('d/m/Y H:i'), $p->booking->code,
                    ltrim($p->booking->field->fields_name, '=+@'), $p->method, $p->amount]);
            }

            foreach ($refunds as $r) {
                fputcsv($file, [$r->processed_at->format('d/m/Y H:i'), $r->booking->code,
                    ltrim($r->booking->field->fields_name, '=+@'), 'refund', -$r->amount]);
            }

            fclose($file);
        }, "laporan_{$this->from}_{$this->to}.csv");
    }

    public function render()
    {
        $payments = $this->payments();
        $refund = (int) $this->refunds()->sum('amount');
        $methods = $payments->groupBy('method')->map->sum('amount');

        if ($refund > 0) {
            $methods->put('refund', -$refund);
        }

        $fields = Booking::with('field')
            ->whereIn('status', ['confirmed', 'checked_in', 'awaiting_settlement', 'completed'])
            ->whereDate('play_date', '>=', $this->from)
            ->whereDate('play_date', '<=', $this->to)
            ->get()
            ->groupBy(fn ($b) => $b->field->fields_name)
            ->map(fn ($items) => [
                'count' => $items->count(),
                'hours' => $items->sum(fn ($b) => (int) $b->end_time - (int) $b->start_time),
                'value' => $items->sum('total_price'),
            ]);

        return view('livewire.admin.reports', [
            'income' => $payments->sum('amount') - $refund,
            'methods' => $methods,
            'fields' => $fields,
        ]);
    }

    private function refunds()
    {
        return Refund::with('booking.field')->done($this->from, $this->to)
            ->orderBy('processed_at')->get();
    }
}