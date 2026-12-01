<x-admin-layout>
    <x-slot name="header">News & Events</x-slot>

    <div class="mb-6 flex justify-between items-center bg-transparent">
        <div>
            <h2 class="text-xl font-bold text-gray-800">What's New</h2>
            <p class="text-sm text-gray-500">Manage announcements, events, and news articles for the homepage.</p>
        </div>
        <a href="{{ route('admin.news.create') }}"
            class="bg-ethio-maroon text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-opacity-90 shadow flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add News Item
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="newsSorting()">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm" id="news-table">
                <thead class="bg-gray-50/80 text-gray-500 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 w-12 text-center"></th>
                        <th class="px-6 py-4 font-medium">Media</th>
                        <th class="px-6 py-4 font-medium">Title</th>
                        <th class="px-6 py-4 font-medium">Date</th>
                        <th class="px-6 py-4 font-medium text-center">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="sortable-list">
                    @forelse($news as $item)
                        <tr class="hover:bg-gray-50/50 transition sort-item" data-id="{{ $item->id }}">
                            <td
                                class="px-6 py-4 text-gray-400 cursor-move text-center handler transition hover:text-ethio-gold">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8h16M4 16h16" />
                                </svg>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title_en }}"
                                        class="w-16 h-12 rounded object-cover border border-gray-200 shadow-sm">
                                @else
                                    <div
                                        class="w-16 h-12 rounded bg-gray-100 flex items-center justify-center text-gray-400 border border-gray-200">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0V20a2 2 0 01-2 2H4a2 2 0 01-2-2V4a2 2 0 012-2h10.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V16z" />
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800 line-clamp-1">{{ $item->title_en }}</p>
                                <p class="text-xs text-gray-500 font-amharic line-clamp-1 break-words max-w-xs">
                                    {{ Str::limit($item->content_en, 50) }}</p>
                            </td>
                            <td class="px-6 py-4 text-gray-600 font-medium whitespace-nowrap">
                                {{ $item->created_at->format('M j, Y') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($item->is_active)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">Published</span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3 text-sm">
                                    <a href="{{ route('admin.news.edit', $item) }}"
                                        class="text-ethio-blue hover:text-blue-800 font-medium inline-flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Delete this news publication?');">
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
                                No news or events published yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($news->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $news->links() }}
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('newsSorting', () => ({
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

                                fetch('{{ route("admin.news.updateOrder") }}', {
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