<x-admin-layout>
    <x-slot name="header">Edit Template: {{ $emailTemplate->name }}</x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">HTML Editor</h2>
                <p class="text-sm text-gray-500 mt-1">Use @{{ variables }} to insert dynamic content.</p>
            </div>
            <a href="{{ route('admin.email-templates.index') }}"
                class="text-sm text-gray-500 hover:text-ethio-dark font-medium">← Back to Templates</a>
        </div>

        <form action="{{ route('admin.email-templates.update', $emailTemplate) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left form area -->
                <div class="lg:col-span-3 space-y-6">

                    <div x-data="{ currentTab: 'en' }">
                        <!-- Language Tabs -->
                        <div class="border-b border-gray-200 mb-6 flex gap-6">
                            <button type="button" @click="currentTab = 'en'"
                                :class="currentTab === 'en' ? 'border-ethio-maroon text-ethio-maroon' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap pb-3 border-b-2 font-medium text-sm transition font-serif flex items-center gap-2">
                                🇬🇧 English Template
                            </button>
                            <button type="button" @click="currentTab = 'am'"
                                :class="currentTab === 'am' ? 'border-ethio-green text-ethio-green' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap pb-3 border-b-2 font-medium text-sm transition flex items-center gap-2">
                                🇪🇹 Amharic Template
                            </button>
                        </div>

                        <!-- English Tab -->
                        <div x-show="currentTab === 'en'" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subject Line (EN) <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="subject_en"
                                    value="{{ old('subject_en', $emailTemplate->subject_en) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                                @error('subject_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">HTML Body (EN) <span
                                        class="text-red-500">*</span></label>
                                <textarea name="body_en" rows="12"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-mono text-sm leading-relaxed"
                                    required>{{ old('body_en', $emailTemplate->body_en) }}</textarea>
                                @error('body_en')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Amharic Tab -->
                        <div x-show="currentTab === 'am'" x-cloak class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subject Line (AM)</label>
                                <input type="text" name="subject_am"
                                    value="{{ old('subject_am', $emailTemplate->subject_am) }}"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold">
                                @error('subject_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">HTML Body (AM)</label>
                                <textarea name="body_am" rows="12"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-ethio-gold font-mono text-sm leading-relaxed">{{ old('body_am', $emailTemplate->body_am) }}</textarea>
                                @error('body_am')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right sidebar context area -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <h3 class="font-semibold text-gray-800 text-sm mb-3">Settings</h3>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $emailTemplate->is_active) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-ethio-maroon focus:ring-ethio-gold">
                            <span class="text-sm font-medium text-gray-700">Template is Active</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-2">If unchecked, this specific email will not be sent by the
                            system.</p>
                    </div>

                    <div class="bg-blue-50/50 rounded-xl p-5 border border-blue-100">
                        <h3 class="font-semibold text-blue-800 text-sm mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Available Variables
                        </h3>
                        <ul
                            class="space-y-3 text-xs text-blue-900/80 font-mono bg-white p-3 rounded border border-blue-100/50 shadow-sm">
                            <li class="flex flex-col gap-0.5"><strong class="text-blue-700">@{{customer_name}}</strong> <span>Guest Full Name</span></li>
                            <li class="flex flex-col gap-0.5"><strong class="text-blue-700">@{{venue_name}}</strong> <span>Restaurant Name</span></li>
                            <li class="flex flex-col gap-0.5"><strong class="text-blue-700">@{{reservation_date}}</strong> <span>Formatted Date</span></li>
                            <li class="flex flex-col gap-0.5"><strong class="text-blue-700">@{{reservation_time}}</strong> <span>Selected TimeSlot</span></li>
                            <li class="flex flex-col gap-0.5"><strong class="text-blue-700">@{{guest_count}}</strong> <span>Number of Guests</span></li>
                            <li class="flex flex-col gap-0.5"><strong class="text-blue-700">@{{reference_code}}</strong> <span>Booking #ID</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="bg-ethio-maroon text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-opacity-90 transition shadow">
                    Save Template
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>