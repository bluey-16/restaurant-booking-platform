<x-admin-layout>
    <x-slot name="header">Bookings Management</x-slot>

    <!-- Header & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">All Reservations</h2>
            <p class="text-sm text-gray-500">Manage, search, and approve pending guest bookings.</p>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">

            <!-- Search -->
            <div class="sm:col-span-2">
                <label class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by name, email, phone, or Ref ID..."
                        class="block w-full pl-10 sm:text-sm border-gray-300 rounded-lg focus:ring-ethio-gold">
                </div>
            </div>

            <!-- Date Filter -->
            <div>
                <label class="sr-only">Date</label>
                <input type="date" name="date" value="{{ request('date') }}"
                    class="block w-full sm:text-sm border-gray-300 rounded-lg focus:ring-ethio-gold">
            </div>

            <!-- Status Filter -->
            <div class="flex gap-2">
                <select name="status" class="block w-full sm:text-sm border-gray-300 rounded-lg focus:ring-ethio-gold">
                    <option value="">All Statuses</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                    <option value="APPROVED" {{ request('status') == 'APPROVED' ? 'selected' : '' }}>Approved</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>Cancelled</option>
                    <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit"
                    class="bg-ethio-dark text-white px-4 py-2 rounded-lg text-sm hover:bg-black transition whitespace-nowrap">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'date', 'status']))
                    <a href="{{ route('admin.bookings.index') }}"
                        class="bg-gray-100 text-gray-600 px-3 py-2 rounded-lg text-sm hover:bg-gray-200 transition whitespace-nowrap flex items-center justify-center"
                        title="Clear Filters">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto min-h-[400px]">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50/80 text-gray-500 uppercase text-xs tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-medium">Guest Info</th>
                        <th class="px-6 py-4 font-medium">Ref Code</th>
                        <th class="px-6 py-4 font-medium">Date & Time</th>
                        <th class="px-6 py-4 font-medium text-center">Party Size</th>
                        <th class="px-6 py-4 font-medium text-center">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-ethio-gold/20 flex items-center justify-center text-ethio-dark font-bold">
                                        {{ strtoupper(substr($booking->customer_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $booking->customer_name }}</p>
                                        <div class="flex flex-col text-xs text-gray-500 mt-1 space-y-0.5">
                                            <a href="mailto:{{ $booking->customer_email }}"
                                                class="hover:text-ethio-blue">{{ $booking->customer_email }}</a>
                                            <a href="tel:{{ $booking->customer_phone }}"
                                                class="hover:text-ethio-blue">{{ $booking->customer_phone }}</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="font-mono font-bold text-ethio-maroon bg-red-50/80 border border-red-100 px-2.5 py-1 rounded shadow-sm tracking-wide">
                                    {{ $booking->reference_code }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">
                                    {{ \Carbon\Carbon::parse($booking->date)->format('D, M j, Y') }}</p>
                                <p class="text-sm text-gray-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-ethio-gold" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $booking->timeSlot?->label ?? \Carbon\Carbon::parse($booking->time_slot)->format('g:i A') }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center justify-center bg-gray-100 text-gray-800 text-xs font-bold px-2.5 py-1 rounded-full border border-gray-200">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    {{ $booking->guest_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($booking->status === 'APPROVED')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Approved
                                    </span>
                                @elseif($booking->status === 'PENDING')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-700 border border-yellow-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span> Pending
                                    </span>
                                @elseif($booking->status === 'CANCELLED')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                        Cancelled
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        Rejected
                                    </span>
                                @endif

                                @if($booking->special_requests)
                                    <div class="mt-2 text-left w-full h-auto whitespace-normal">
                                        <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Requests:
                                        </p>
                                        <p class="text-xs text-gray-600 bg-yellow-50/50 p-1.5 rounded border border-yellow-100 italic line-clamp-2"
                                            title="{{ $booking->special_requests }}">
                                            {{ $booking->special_requests }}
                                        </p>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 text-sm">
                                    @if($booking->status === 'PENDING')
                                        <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="text-green-700 bg-green-50 hover:bg-green-100 font-medium px-3 py-1.5 rounded transition">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST"
                                            onsubmit="return confirm('Reject this booking?');">
                                            @csrf
                                            <button type="submit"
                                                class="text-red-700 bg-red-50 hover:bg-red-100 font-medium px-3 py-1.5 rounded transition">
                                                Reject
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                        onsubmit="return confirm('Delete this record permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-gray-500 hover:bg-gray-100 font-medium px-2 py-1.5 rounded transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div
                                    class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-gray-500 font-medium">No reservations found.</p>
                                <p class="text-sm text-gray-400 mt-1">Try adjusting your search or filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>