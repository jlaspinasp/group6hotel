<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function revenue(Request $request)
    {
        [$from, $to] = $this->range($request);

        $base = fn () => DB::table('payments')->whereBetween('paid_at', [$from, $to]);

        $daily = $base()
            ->selectRaw('DATE(paid_at) as day, COUNT(*) as payments, SUM(amount) as total')
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('day')
            ->get();

        $byMethod = $base()
            ->selectRaw('method, COUNT(*) as payments, SUM(amount) as total')
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $grand = (float) $daily->sum('total');

        if ($request->query('export') === 'csv') {
            return $this->csv(
                'revenue-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv',
                ['Date', 'Payments', 'Total'],
                $daily->map(fn ($d) => [$d->day, $d->payments, $d->total])
            );
        }

        return view('reports.revenue', compact('from', 'to', 'daily', 'byMethod', 'grand'));
    }

    public function reservations(Request $request)
    {
        [$from, $to] = $this->range($request);

        $reservations = Reservation::with(['guest', 'room.roomType'])
            ->whereBetween('check_in_date', [$from->toDateString(), $to->toDateString()])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('check_in_date')
            ->get();

        $totalAmount = (float) $reservations->where('status', '!=', 'cancelled')->sum('total_amount');

        if ($request->query('export') === 'csv') {
            return $this->csv(
                'reservations-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv',
                ['Reference', 'Guest', 'Room', 'Check-in', 'Check-out', 'Status', 'Total'],
                $reservations->map(fn ($r) => [
                    $r->reference_no,
                    $r->guest->full_name,
                    $r->room->room_number,
                    $r->check_in_date->format('Y-m-d'),
                    $r->check_out_date->format('Y-m-d'),
                    $r->status,
                    $r->total_amount,
                ])
            );
        }

        return view('reports.reservations', compact('from', 'to', 'reservations', 'totalAmount'));
    }

    public function occupancy(Request $request)
    {
        [$from, $to] = $this->range($request);

        $totalRooms = Room::count();

        $booked = Reservation::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->whereDate('check_in_date', '<=', $to->toDateString())
            ->whereDate('check_out_date', '>', $from->toDateString())
            ->get(['room_id', 'check_in_date', 'check_out_date']);

        $rows = [];
        foreach (CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()) as $day) {
            $d = $day->toDateString();
            $occupied = $booked->filter(
                fn ($r) => $r->check_in_date->toDateString() <= $d && $r->check_out_date->toDateString() > $d
            )->count();

            $rows[] = [
                'date' => $d,
                'occupied' => $occupied,
                'total' => $totalRooms,
                'rate' => $totalRooms > 0 ? round($occupied / $totalRooms * 100, 1) : 0,
            ];
        }

        $average = count($rows) ? round(collect($rows)->avg('rate'), 1) : 0;

        if ($request->query('export') === 'csv') {
            return $this->csv(
                'occupancy-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv',
                ['Date', 'Rooms occupied', 'Total rooms', 'Occupancy %'],
                collect($rows)->map(fn ($r) => [$r['date'], $r['occupied'], $r['total'], $r['rate']])
            );
        }

        return view('reports.occupancy', compact('from', 'to', 'rows', 'average', 'totalRooms'));
    }

    // ---------- helpers ----------

    private function range(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = Carbon::parse($data['from'] ?? now()->startOfMonth())->startOfDay();
        $to = Carbon::parse($data['to'] ?? now())->endOfDay();

        return [$from, $to];
    }

    private function csv(string $filename, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header, ',', '"', '');
            foreach ($rows as $row) {
                fputcsv($out, $row, ',', '"', '');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}