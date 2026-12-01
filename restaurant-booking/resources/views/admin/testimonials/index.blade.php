<x-admin-layout>
    <x-slot name="header">Testimonials</x-slot>

    <div class="mb-6 flex justify-between items-center bg-transparent">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Client Reviews</h2>
            <p class="text-sm text-gray-500">Manage feedback from your customers to build trust on the homepage.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}"
            class="bg-ethio-maroon text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-opacity-90 shadow flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Testimonial
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="reviewSorting()">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm" id="testimonials-table">
                <thead class="bg-gray-50/80 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 w-12 text-center"></th>
                        <th class="px-6 py-4 font-medium">Avatar</th>
                        <th class="px-6 py-4 font-medium">Client</th>
                        <th class="px-6 py-4 font-medium">Review snippet</th>
                        <th class="px-6 py-4 font-medium text-center">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="sortable-list">
                    @forelse($testimonials as $item)
                        <tr class="hover:bg-gray-50/50 transition sort-item" data-id="{{ $item->id }}">
                            <td
                                class="px-6 py-4 text-gray-400 cursor-move text-center handler transition hover:text-ethio-gold">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8h16M4 16h16" />
                                </svg>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->avatar_url)
                                    <img src="{{ $item->avatar_url }}" alt="{{ $item->client_name }}"
                                        class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-sm">
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full bg-ethio-gold/20 flex items-center justify-center text-ethio-gold font-bold">
                                        {{ substr($item->client_name, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $item->client_name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->role_en ?? 'Customer' }}</p>
                            </td>
                            <td class="px-6 py-4 text-gray-600 font-medium">
                                <p class="line-clamp-2 max-w-sm italic">"{{ Str::limit($item->content_en, 80) }}"</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($item->is_active)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">Visible</span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Hidden</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3 text-sm">
                                    <a href="{{ route('admin.testimonials.edit', $item) }}"
                                        class="text-ethio-blue hover:text-blue-800 font-medium inline-flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium inline-flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                No testimonials added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('reviewSorting', () => ({
                init() {
                    const el = document.getElementById('sortable-list');
                    if (el) {
                        Sortable.create(el, {
                            handle: '.handler',
                            animation: 150,
                            ghostClass: 'bg-gray-50',
                            onEnd: (evt) => {
                                let items = [];
                                document.querySelectorAll('.sort-item').forEach((row, index) => {
                                    items.push({
                                        id: row.dataset.id,
                                        sort_order: (index + 1) * 10
                                    });
                                });

                                fetch('{{ route("admin.testimonials.updateOrder") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({ items: items })
                                });
                            }
                        });
                    }
                }
            }));
        });
    </script>
</x-admin-layout>