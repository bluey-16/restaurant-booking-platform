<x-admin-layout header="Time Slots">
    <div class="mt-6">
        <div class="flex items-center justify-between mb-6">
            <p class="text-sm text-gray-500">Manage the bookable time slots shown to customers on the reservation page.
            </p>
            <a href="{{ route('admin.time-slots.create') }}"
                class="bg-ethio-maroon text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-opacity-90 transition shadow-sm">
                + Add Time Slot
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Label</th>
                        <th class="px-6 py-3 text-left">Time</th>
                        <th class="px-6 py-3 text-left">Max Capacity</th>
                        <th class="px-6 py-3 text-left">Day</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($timeSlots as $slot)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $slot->label }}</td>
                            <td class="px-6 py-3 text-gray-600 font-mono">
                                {{ \Carbon\Carbon::parse($slot->time)->format('g:i A') }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $slot->max_capacity }} guests</td>
                            <td class="px-6 py-3 text-gray-500">
                                @php
                                    $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                                @endphp
                                {{ is_null($slot->day_of_week) ? 'Every day' : ($days[$slot->day_of_week] ?? '—') }}
                            </td>
                            <td class="px-6 py-3">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $slot->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $slot->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right space-x-3">
                                <a href="{{ route('admin.time-slots.edit', $slot) }}"
                                    class="text-blue-600 hover:underline text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.time-slots.destroy', $slot) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this time slot?')"
                                        class="text-red-500 hover:underline text-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                No time slots yet. <a href="{{ route('admin.time-slots.create') }}"
                                    class="text-ethio-maroon underline">Add your first one.</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>