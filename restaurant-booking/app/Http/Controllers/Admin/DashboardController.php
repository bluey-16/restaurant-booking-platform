<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RoomTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dateFilter = $request->query('date_filter', 'week'); // 'today', 'week', 'month', 'custom'

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        $labelFormat = 'M d';

        if ($dateFilter === 'today') {
            // handled
        } elseif ($dateFilter === 'week') {
            $startDate = Carbon::today()->subDays(6);
        } elseif ($dateFilter === 'month') {
            $startDate = Carbon::today()->subDays(29);
        } elseif ($dateFilter === 'custom') {
            $startDate = Carbon::parse($request->query('start_date', Carbon::today()->subDays(6)));
            $endDate = Carbon::parse($request->query('end_date', Carbon::today()));
        }

        $baseQuery = Booking::whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]);

        // 1. Core Metrics
        $totalBookings = (clone $baseQuery)->count();
        $pendingCount = (clone $baseQuery)->where('status', 'PENDING')->count();
        $approvedCount = (clone $baseQuery)->where('status', 'APPROVED')->count();
        $cancelledCount = (clone $baseQuery)->where('status', 'CANCELLED')->count();

        // 2. Bookings Over Time Chart
        $bookingsChartData = (clone $baseQuery)
            ->select('date', DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartLabels = $bookingsChartData->map(function ($item) use ($labelFormat) {
            return Carbon::parse($item->date)->format($labelFormat);
        });
        $chartData = $bookingsChartData->pluck('count');

        // 3. Peak Time Slots
        $peakTimesRaw = (clone $baseQuery)
            ->select('time_slot', DB::raw('count(*) as count'))
            ->groupBy('time_slot')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        $peakTimeLabels = $peakTimesRaw->pluck('time_slot');
        $peakTimeData = $peakTimesRaw->pluck('count');

        // 4. Table/Room Usage Statistics
        $roomStatsRaw = (clone $baseQuery)
            ->whereNotNull('room_id')
            ->select('room_id', DB::raw('count(*) as count'))
            ->groupBy('room_id')
            ->orderByDesc('count')
            ->get();

        // Map to room names
        $rooms = RoomTable::whereIn('id', $roomStatsRaw->pluck('room_id'))->get()->keyBy('id');
        $roomLabels = $roomStatsRaw->map(function ($item) use ($rooms) {
            return $rooms->has($item->room_id) ? $rooms[$item->room_id]->name : 'Unknown';
        });
        $roomData = $roomStatsRaw->pluck('count');

        // 5. Guest Count Trends (Average Party Size)
        $avgPartySize = (clone $baseQuery)->avg('guest_count') ?? 0;
        $guestTrendsRaw = (clone $baseQuery)
            ->select('date', DB::raw('avg(guest_count) as avg_guests'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $guestTrendLabels = $guestTrendsRaw->map(function ($item) use ($labelFormat) {
            return Carbon::parse($item->date)->format($labelFormat);
        });
        $guestTrendData = $guestTrendsRaw->map(function ($item) {
            return round($item->avg_guests, 1); });

        // 6. Recent Bookings List
        $recentBookings = Booking::with('timeSlot')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'dateFilter',
            'startDate',
            'endDate',
            'totalBookings',
            'pendingCount',
            'approvedCount',
            'cancelledCount',
            'chartLabels',
            'chartData',
            'peakTimeLabels',
            'peakTimeData',
            'roomLabels',
            'roomData',
            'avgPartySize',
            'guestTrendLabels',
            'guestTrendData',
            'recentBookings'
        ));
    }
}
