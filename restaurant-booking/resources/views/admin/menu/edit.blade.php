<x-admin-layout>
    <x-slot name="header">Edit Menu Item: {{ $menu->name_en }}</x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Edit Dish</h2>
            </div>
            <a href="{{ route('admin.menu.index') }}" class="text-sm text-gray-500 hover:text-ethio-dark font-medium">←
                Back to Menu</a>
        </div>

        <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name EN -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name (English) <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name_en" value="{{ old('name_en', $menu->name_en) }}" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                    @error('name_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Name AM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name (Amharic) <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name_am" value="{{ old('name_am', $menu->name_am) }}" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-amharic">
                    @error('name_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Desc EN -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (English)</label>
                    <textarea name="description_en" rows="3"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">{{ old('description_en', $menu->description_en) }}</textarea>
                    @error('description_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Desc AM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Amharic)</label>
                    <textarea name="description_am" rows="3"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-amharic">{{ old('description_am', $menu->description_am) }}</textarea>
                    @error('description_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category <span
                            class="text-red-500">*</span></label>
                    <select name="category_id" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name_en }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price ($) <span
                            class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $menu->price) }}" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                    @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Image Upload -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Features Image</label>
                    @if($menu->image_url)
                        <div class="mb-3">
                            <img src="{{ $menu->image_url }}" alt="Preview"
                                class="h-24 w-24 object-cover rounded-lg border border-gray-200">
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-ethio-gold/10 file:text-ethio-gold hover:file:bg-ethio-gold/20 cursor-pointer border border-gray-200 rounded-lg shadow-sm px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image. Recommended: JPG, PNG or
                        WebP under 2MB.</p>
                    @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Toggles -->
                <div
                    class="col-span-1 md:col-span-2 flex items-center gap-8 bg-gray-50 p-5 rounded-xl border border-gray-100 mt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-ethio-green focus:ring-ethio-green h-4 w-4">
                        <span class="text-sm font-medium text-gray-700">Currently Available</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_highlight" value="1" {{ old('is_highlight', $menu->is_highlight) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-ethio-gold focus:ring-ethio-gold h-4 w-4">
                        <span class="text-sm font-medium text-gray-700">Highlight on Homepage</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="bg-ethio-maroon text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-opacity-90 transition shadow">
                    Update Menu Item
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>