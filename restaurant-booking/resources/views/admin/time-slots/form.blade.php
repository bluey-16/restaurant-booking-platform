<x-admin-layout header="{{ isset($timeSlot) ? 'Edit Time Slot' : 'New Time Slot' }}">
    <div class="mt-6 max-w-xl">
        <form method="POST" action="{{ isset($timeSlot) ? route('admin.time-slots.update', $timeSlot) : route('admin.time-slots.store') }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-5">
            @csrf
            @if(isset($timeSlot)) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Display Label <span class="text-red-500">*</span></label>
                <input type="text" name="label" value="{{ old('label', $timeSlot->label ?? '') }}" required
                       placeholder="e.g. 7:00 PM"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold @error('label') border-red-400 @enderror">
                @error('label')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Time (24h) <span class="text-red-500">*</span></label>
                <input type="time" name="time" value="{{ old('time', isset($timeSlot) ? \Carbon\Carbon::parse($timeSlot->time)->format('H:i') : '') }}" required
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold @error('time') border-red-400 @enderror">
                @error('time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Capacity (guests) <span class="text-red-500">*</span></label>
                <input type="number" name="max_capacity" value="{{ old('max_capacity', $timeSlot->max_capacity ?? 50) }}" min="1" max="500" required
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold @error('max_capacity') border-red-400 @enderror">
                @error('max_capacity')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Day of Week</label>
                <select name="day_of_week" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold focus:border-ethio-gold">
                    <option value="">Every Day</option>
                    @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $i => $day)
                        <option value="{{ $i }}" {{ old('day_of_week', $timeSlot->day_of_week ?? '') == $i ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Leave "Every Day" for slots available all week.</p>
            </div>

            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $timeSlot->is_active ?? true) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-ethio-maroon focus:ring-ethio-gold">
                <label for="is_active" class="text-sm font-medium text-gray-700">Active (visible to customers)</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-ethio-maroon text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-opacity-90 transition shadow-sm">
                    {{ isset($timeSlot) ? 'Update Slot' : 'Create Slot' }}
                </button>
                <a href="{{ route('admin.time-slots.index') }}" class="text-gray-500 hover:text-gray-700 px-4 py-2.5 text-sm">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
