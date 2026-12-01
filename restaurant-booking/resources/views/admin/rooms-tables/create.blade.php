<x-admin-layout>
    <x-slot name="header">Add Table / Room</x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">New Table / Room</h2>
            <a href="{{ route('admin.rooms-tables.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back
            </a>
        </div>
        <form action="{{ route('admin.rooms-tables.store') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name / Number <span class="text-red-500">*</span></label>
                <input type="text" name="name_or_number" value="{{ old('name_or_number') }}" required placeholder="e.g. Table 5, VIP Room A"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                @error('name_or_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Capacity <span class="text-red-500">*</span></label>
                    <input type="number" name="capacity" value="{{ old('capacity', 2) }}" required min="1" max="100"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                    @error('capacity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                        <option value="GENERAL_FLOOR" {{ old('type') == 'GENERAL_FLOOR' ? 'selected' : '' }}>General Floor</option>
                        <option value="PRIVATE_ROOM"  {{ old('type') == 'PRIVATE_ROOM'  ? 'selected' : '' }}>Private Room</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Seating Area</label>
                <select name="area_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold text-sm">
                    <option value="">— No Area —</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name_en }}</option>
                    @endforeach
                </select>
                @if($areas->isEmpty())
                    <p class="mt-1 text-xs text-gray-400">No areas defined yet. <a href="{{ route('admin.areas.create') }}" class="text-ethio-gold underline">Create an area first.</a></p>
                @endif
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="is_available" id="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}
                    class="h-5 w-5 text-ethio-gold border-gray-300 rounded">
                <label for="is_available" class="ml-3 text-sm font-medium text-gray-700">Available for Booking</label>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.rooms-tables.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-ethio-maroon text-white text-sm font-medium rounded-lg hover:bg-red-800 transition">Create</button>
            </div>
        </form>
    </div>
</x-admin-layout>