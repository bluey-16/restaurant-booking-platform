<x-admin-layout>
    <x-slot name="header">Dashboard Analytics</x-slot>

    <!-- Header & Date Filters -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Booking Overview</h2>
            <p class="text-sm text-gray-500">Insights and trends for your restaurant operations.</p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}"
            class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-lg shadow-sm border border-gray-100"
            x-data="{ filter: '{{ $dateFilter }}' }">
            <select name="date_filter" x-model="filter" onchange="if(this.value !== 'custom') this.form.submit()"
                class="text-sm border-gray-200 rounded-md focus:ring-ethio-gold">
                <option value="today">Today</option>
                <option value="week">Last 7 Days</option>
                <option value="month">Last 30 Days</option>
                <option value="custom">Custom Range</option>
            </select>

            <div x-show="filter === 'custom'" class="flex items-center gap-2" x-cloak>
                <input type="date" name="start_date" value="{{ $startDate->toDateString() }}"
                    class="text-sm border-gray-200 rounded-md">
                <span class="text-gray-400">-</span>
                <input type="date" name="end_date" value="{{ $endDate->toDateString() }}"
                    class="text-sm border-gray-200 rounded-md">
                <button type="submit"
                    class="bg-gray-800 text-white px-3 py-1.5 rounded-md text-sm hover:bg-black transition">Apply</button>
            </div>
        </form>
    </div>

    <!-- Core Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 mt-2">
        <div
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Total Bookings</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalBookings }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Approved</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-ethio-green">{{ $approvedCount }}</h3>
                        <span class="text-sm text-gray-400 font-medium">/ {{ $pendingCount }} pending</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-full bg-ethio-green/10 flex items-center justify-center text-ethio-green">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Peak Time</p>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $peakTimeLabels->first() ? \Carbon\Carbon::parse($peakTimeLabels->first())->format('g:i A') : 'N/A' }}
                    </h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-ethio-gold/10 flex items-center justify-center text-ethio-gold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div
            class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Avg. Party Size</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($avgPartySize, 1) }}</h3>
                </div>
                <div
                    class="w-10 h-10 rounded-full bg-ethio-maroon/10 flex items-center justify-center text-ethio-maroon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        <!-- Main Line Chart: Bookings over time -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 lg:col-span-2">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Bookings Over Time</h3>
            <div class="relative h-64 w-full">
                <canvas id="bookingsChart"></canvas>
            </div>
        </div>

        <!-- Status Pie Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Reservation Status Overview</h3>
            <div class="relative h-64 w-full flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Peak Times Bar Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Most Requested Time Slots</h3>
            <div class="relative h-64 w-full">
                <canvas id="peakTimeChart"></canvas>
            </div>
        </div>

        <!-- Table Usage Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Table Usage Statistics</h3>
            <div class="relative h-64 w-full">
                <canvas id="roomUsageChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Recent Bookings</h2>
            </div>
            <a href="{{ route('admin.bookings.index') }}"
                class="text-sm text-ethio-blue font-medium hover:underline">View All &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-medium">Guest</th>
                        <th class="px-6 py-4 font-medium">Reference</th>
                        <th class="px-6 py-4 font-medium">Date & Time</th>
                        <th class="px-6 py-4 font-medium text-center">Party Size</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentBookings as $booking)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $booking->customer_email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="font-mono font-medium text-ethio-maroon bg-red-50 px-2 py-1 rounded">{{ $booking->reference_code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ \Carbon\Carbon::parse($booking->date)->format('M j, Y') }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $booking->timeSlot?->label ?? \Carbon\Carbon::parse($booking->time_slot)->format('g:i A') }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-gray-700 text-center font-bold">
                                {{ $booking->guest_count }}
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'APPROVED')
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">Approved</span>
                                @elseif($booking->status === 'PENDING')
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700">Pending</span>
                                @elseif($booking->status === 'CANCELLED')
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Cancelled</span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                No bookings found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // 1. Line Chart: Bookings Over Time
            const ctxBookings = document.getElementById('bookingsChart').getContext('2d');
            new Chart(ctxBookings, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Total Bookings',
                        data: {!! json_encode($chartData) !!},
                        borderColor: '#982b35', // ethio-maroon
                        backgroundColor: 'rgba(152, 43, 53, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#eab308', // ethio-gold
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // 2. Pie Chart: Status Overview
            const ctxStatus = document.getElementById('statusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Approved', 'Cancelled'],
                    datasets: [{
                        data: [{{ $pendingCount }}, {{ $approvedCount }}, {{ $cancelledCount }}],
                        backgroundColor: ['#eab308', '#22c55e', '#d1d5db'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            // 3. Bar Chart: Peak Times
            const ctxPeak = document.getElementById('peakTimeChart').getContext('2d');
            new Chart(ctxPeak, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($peakTimeLabels->map(function ($time) {
    return \Carbon\Carbon::parse($time)->format('g:i A'); })) !!},
                    datasets: [{
                        label: 'Requested Count',
                        data: {!! json_encode($peakTimeData) !!},
                        backgroundColor: '#eab308',
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                    plugins: { legend: { display: false } }
                }
            });

            // 4. Bar Chart: Room/Table Usage
            const ctxRoom = document.getElementById('roomUsageChart').getContext('2d');
            new Chart(ctxRoom, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($roomLabels) !!},
                    datasets: [{
                        label: 'Usage Count',
                        data: {!! json_encode($roomData) !!},
                        backgroundColor: '#16a34a', // ethio-green
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                    plugins: { legend: { display: false } }
                }
            });

        });
    </script>
</x-admin-layout>