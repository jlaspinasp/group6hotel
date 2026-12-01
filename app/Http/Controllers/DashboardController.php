<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Guests have no dashboard: their front door is the bookings list
        if (! $request->user()->hasRole('admin', 'staff')) {
            return redirect()->route('portal.reservations');
        }

        // Query Builder statistics
        $totalRooms = DB::table('rooms')->count();
        $roomCounts = DB::table('rooms')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $occupied = (int) ($roomCounts['occupied'] ?? 0);
        $occupancyRate = $totalRooms > 0 ? round($occupied / $totalRooms * 100) : 0;

        $arrivalsToday = DB::table('reservations')
            ->where('status', 'confirmed')
            ->whereDate('check_in_date', today())
            ->count();

        $departuresToday = DB::table('reservations')
            ->where('status', 'checked_in')
            ->whereDate('check_out_date', today())
            ->count();

        $monthRevenue = (float) DB::table('payments')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount');

        $openInvoiceIds = DB::table('invoices')->where('status', '!=', 'paid')->select('id');
        $billed = (float) DB::table('invoices')->where('status', '!=', 'paid')->sum('total');
        $paidOnOpen = (float) DB::table('payments')->whereIn('invoice_id', $openInvoiceIds)->sum('amount');
        $outstanding = max(0, $billed - $paidOnOpen);

        // Eloquent lists
        $arrivals = Reservation::with(['guest', 'room'])
            ->where('status', 'confirmed')->whereDate('check_in_date', today())->take(5)->get();

        $departures = Reservation::with(['guest', 'room'])
            ->where('status', 'checked_in')->whereDate('check_out_date', today())->take(5)->get();

        $recent = Reservation::with(['guest', 'room'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalRooms', 'roomCounts', 'occupied', 'occupancyRate',
            'arrivalsToday', 'departuresToday', 'monthRevenue', 'outstanding',
            'arrivals', 'departures', 'recent'
        ));
    }
}