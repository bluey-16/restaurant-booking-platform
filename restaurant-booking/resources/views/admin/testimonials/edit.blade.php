<x-admin-layout>
    <x-slot name="header">Edit Testimonial: {{ $testimonial->client_name }}</x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Edit Review</h2>
            </div>
            <a href="{{ route('admin.testimonials.index') }}"
                class="text-sm text-gray-500 hover:text-ethio-dark font-medium">← Back to Testimonials</a>
        </div>

        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST"
            enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Client Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}"
                        required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                    @error('client_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Avatar Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Client Avatar Image</label>
                    @if($testimonial->avatar_url)
                        <div class="mb-3">
                            <img src="{{ $testimonial->avatar_url }}" alt="Preview"
                                class="h-16 w-16 object-cover rounded-full border border-gray-200">
                        </div>
                    @endif
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-ethio-gold/10 file:text-ethio-gold hover:file:bg-ethio-gold/20 cursor-pointer border border-gray-200 rounded-lg shadow-sm px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image.</p>
                    @error('avatar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Role EN -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role / Subtitle (English)</label>
                    <input type="text" name="role_en" value="{{ old('role_en', $testimonial->role_en) }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                    @error('role_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Role AM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role / Subtitle (Amharic)</label>
                    <input type="text" name="role_am" value="{{ old('role_am', $testimonial->role_am) }}"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-amharic">
                    @error('role_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Review EN -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Review Content (English) <span
                            class="text-red-500">*</span></label>
                    <textarea name="content_en" rows="4" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">{{ old('content_en', $testimonial->content_en) }}</textarea>
                    @error('content_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Review AM -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Review Content (Amharic)</label>
                    <textarea name="content_am" rows="4"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-amharic">{{ old('content_am', $testimonial->content_am) }}</textarea>
                    @error('content_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Active Toggle -->
                <div class="col-span-1 md:col-span-2">
                    <label
                        class="flex items-center gap-2 cursor-pointer bg-white p-4 rounded-xl border border-gray-100 hover:border-ethio-gold transition w-max">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-ethio-green focus:ring-ethio-green h-5 w-5">
                        <span class="text-sm font-bold text-gray-800">Publish this testimonial</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="bg-ethio-maroon text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-opacity-90 transition shadow">
                    Update Testimonial
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>