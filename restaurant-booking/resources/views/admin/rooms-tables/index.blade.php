<x-admin-layout>
    <x-slot name="header">Rooms & Tables</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Rooms & Tables</h2>
            <p class="text-sm text-gray-500">Manage table inventory and seating capacity.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.areas.index') }}"
                class="bg-ethio-dark text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-black transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Manage Areas
            </a>
            <a href="{{ route('admin.rooms-tables.create') }}"
                class="bg-ethio-maroon text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-800 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Table
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('admin.rooms-tables.index') }}"
            class="flex flex-col sm:flex-row gap-3 flex-wrap">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search table name..."
                        class="block w-full pl-9 text-sm border-gray-300 rounded-lg focus:ring-ethio-gold">
                </div>
            </div>
            <select name="type" class="text-sm border-gray-300 rounded-lg focus:ring-ethio-gold">
                <option value="">All Types</option>
                <option value="GENERAL_FLOOR" {{ request('type') == 'GENERAL_FLOOR' ? 'selected' : '' }}>General Floor
                </option>
                <option value="PRIVATE_ROOM" {{ request('type') == 'PRIVATE_ROOM' ? 'selected' : '' }}>Private Room
                </option>
            </select>
            <select name="area_id" class="text-sm border-gray-300 rounded-lg focus:ring-ethio-gold">
                <option value="">All Areas</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>
                        {{ $area->name_en }}</option>
                @endforeach
            </select>
            <button type="submit"
                class="bg-ethio-dark text-white px-4 py-2 rounded-lg text-sm hover:bg-black transition">Filter</button>
            @if(request()->anyFilled(['search', 'type', 'area_id']))
                <a href="{{ route('admin.rooms-tables.index') }}"
                    class="bg-gray-100 text-gray-600 px-3 py-2 rounded-lg text-sm hover:bg-gray-200 flex items-center">Clear</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50/80 text-gray-500 uppercase text-xs tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-medium">Table / Room</th>
                        <th class="px-6 py-4 font-medium">Area</th>
                        <th class="px-6 py-4 font-medium text-center">Capacity</th>
                        <th class="px-6 py-4 font-medium">Type</th>
                        <th class="px-6 py-4 font-medium text-center">Available</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($roomsTables as $table)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">{{ $table->name_or_number }}</td>
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                @if($table->area)
                                    <span
                                        class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded font-medium">{{ $table->area->name_en }}</span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-ethio-gold/10 text-ethio-dark font-bold text-sm">{{ $table->capacity }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $table->type === 'PRIVATE_ROOM' ? 'bg-purple-50 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $table->type === 'PRIVATE_ROOM' ? 'Private Room' : 'General Floor' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($table->is_available)
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-700"><span
                                            class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Yes</span>
                                @else
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-600">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.rooms-tables.edit', $table) }}"
                                        class="text-xs bg-gray-50 text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded font-medium transition">Edit</a>
                                    <form action="{{ route('admin.rooms-tables.destroy', $table) }}" method="POST"
                                        onsubmit="return confirm('Delete {{ $table->name_or_number }}?');">
                                        @csrf @method('DELETE')
                                        <button
                                            class="text-gray-400 hover:text-red-600 hover:bg-red-50 p-1.5 rounded transition">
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
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No tables found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($roomsTables->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">{{ $roomsTables->links() }}</div>
        @endif
    </div>
</x-admin-layout>