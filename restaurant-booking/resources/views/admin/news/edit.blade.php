<x-admin-layout>
    <x-slot name="header">Edit News Item</x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Edit Publication</h2>
            </div>
            <a href="{{ route('admin.news.index') }}" class="text-sm text-gray-500 hover:text-ethio-dark font-medium">←
                Back to News</a>
        </div>

        <form action="{{ route('admin.news.update', $newsItem) }}" method="POST" enctype="multipart/form-data"
            class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <!-- Title & Content EN -->
                <div class="bg-gray-50 p-5 rounded-lg border border-gray-100 space-y-4">
                    <h3
                        class="text-sm font-bold text-gray-700 uppercase tracking-widest mb-2 border-b border-gray-200 pb-2">
                        English Content</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Headline <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="title_en" value="{{ old('title_en', $newsItem->title_en) }}" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                        @error('title_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">HTML Story Content <span
                                class="text-red-500">*</span></label>
                        <textarea name="content_en" rows="5" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">{{ old('content_en', $newsItem->content_en) }}</textarea>
                        @error('content_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Title & Content AM -->
                <div class="bg-blue-50/50 p-5 rounded-lg border border-blue-100 space-y-4">
                    <h3
                        class="text-sm font-bold text-blue-800 uppercase tracking-widest mb-2 border-b border-blue-200 pb-2">
                        Amharic Translation</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Headline (Amharic)</label>
                        <input type="text" name="title_am" value="{{ old('title_am', $newsItem->title_am) }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-amharic">
                        @error('title_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Story Content (Amharic)</label>
                        <textarea name="content_am" rows="5"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-amharic">{{ old('content_am', $newsItem->content_am) }}</textarea>
                        @error('content_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Media Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
                    @if($newsItem->image_url)
                        <div class="mb-3">
                            <img src="{{ $newsItem->image_url }}" alt="Preview"
                                class="h-32 object-cover rounded-lg border border-gray-200">
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-ethio-gold/10 file:text-ethio-gold hover:file:bg-ethio-gold/20 cursor-pointer border border-gray-200 rounded-lg shadow-sm px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image. Recommended: JPG, PNG or
                        WebP under 3MB.</p>
                    @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Active Toggle -->
                <label
                    class="flex items-center gap-2 cursor-pointer bg-white p-4 rounded-xl border border-gray-100 mt-2 hover:border-ethio-gold transition">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $newsItem->is_active) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-ethio-green focus:ring-ethio-green h-5 w-5">
                    <div>
                        <span class="text-sm font-bold text-gray-800 block">Published Globally</span>
                        <span class="text-xs text-gray-500 font-medium">Clear this box to keep this news post as a
                            hidden draft.</span>
                    </div>
                </label>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="bg-ethio-maroon text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-opacity-90 transition shadow">
                    Update News
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>