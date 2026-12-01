<x-admin-layout>
    <x-slot name="header">Edit Area: {{ $area->name_en }}</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Edit Seating Area</h2>
            <a href="{{ route('admin.areas.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Back
            </a>
        </div>
        <form action="{{ route('admin.areas.update', $area) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name (English) <span class="text-red-500">*</span></label>
                    <input type="text" name="name_en" value="{{ old('name_en', $area->name_en) }}" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                    @error('name_en') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name (Amharic)</label>
                    <input type="text" name="name_am" value="{{ old('name_am', $area->name_am) }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm font-amharic">
                </div>
            </div>
            <div class="w-32">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $area->sort_order) }}" min="0"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
            </div>
            <div class="flex items-center pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $area->is_active) ? 'checked' : '' }}
                    class="h-5 w-5 text-ethio-gold border-gray-300 rounded">
                <label for="is_active" class="ml-3 text-sm font-medium text-gray-700">Area is Active</label>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.areas.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-ethio-maroon text-white text-sm font-medium rounded-lg hover:bg-red-800 transition">Update Area</button>
            </div>
        </form>
    </div>
</x-admin-layout>
