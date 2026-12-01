<x-admin-layout>
    <x-slot name="header">Area Management</x-slot>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Seating Areas</h2>
            <p class="text-sm text-gray-500">Organise tables by Indoor, Outdoor, VIP, Rooftop, etc.</p>
        </div>
        <a href="{{ route('admin.areas.create') }}"
            class="bg-ethio-maroon text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-800 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Area
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50/80 text-gray-500 uppercase text-xs tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-medium">Area Name</th>
                        <th class="px-6 py-4 font-medium text-center">Tables</th>
                        <th class="px-6 py-4 font-medium text-center">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($areas as $area)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $area->name_en }}</p>
                                @if($area->name_am)
                                    <p class="text-xs text-gray-400 font-amharic">{{ $area->name_am }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-ethio-gold/10 text-ethio-dark font-bold text-sm">{{ $area->tables_count }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.areas.toggle', $area) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold transition {{ $area->is_active ? 'bg-green-50 text-green-700 border border-green-200 hover:bg-green-100' : 'bg-gray-100 text-gray-600 border border-gray-200 hover:bg-gray-200' }}">
                                        @if($area->is_active) <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Active @else Hidden @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.areas.edit', $area) }}"
                                        class="text-xs bg-gray-50 text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded font-medium transition">Edit</a>
                                    <form action="{{ route('admin.areas.destroy', $area) }}" method="POST"
                                        onsubmit="return confirm('Delete this area? Tables in this area will be unassigned.');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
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
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 text-sm">No seating areas defined
                                yet. Add your first area to organise tables.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($areas->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">{{ $areas->links() }}</div>
        @endif
    </div>
</x-admin-layout>