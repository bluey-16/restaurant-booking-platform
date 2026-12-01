<x-public-layout>
    <div class="max-w-3xl mx-auto px-4 py-12 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold font-serif text-ethio-dark">{{ __('public.make_reservation') }}</h1>
            <p class="mt-3 text-gray-500">{{ __('public.make_reservation_subtitle') }}</p>
        </div>

        @if(session('error'))
            <div
                class="rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 mb-6 flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Multi-Step Form (Alpine.js) -->
        <div x-data="reservationForm()" class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

            <!-- Step Indicator -->
            <div class="flex border-b border-gray-100">
                <template x-for="(label, i) in steps" :key="i">
                    <div class="flex-1 py-4 text-center text-sm font-semibold relative"
                        :class="currentStep === i + 1 ? 'text-ethio-maroon border-b-2 border-ethio-maroon' : (currentStep > i + 1 ? 'text-green-600' : 'text-gray-400')">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="inline-flex w-5 h-5 rounded-full text-xs items-center justify-center"
                                :class="currentStep > i + 1 ? 'bg-green-500 text-white' : (currentStep === i + 1 ? 'bg-ethio-maroon text-white' : 'bg-gray-200 text-gray-500')">
                                <template x-if="currentStep > i + 1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </template>
                                <template x-if="currentStep <= i + 1">
                                    <span x-text="i + 1"></span>
                                </template>
                            </span>
                            <span x-text="label"></span>
                        </span>
                    </div>
                </template>
            </div>

            <form method="POST" action="{{ route('reserve.store') }}" @submit.prevent="submitForm($event)"
                class="p-6 sm:p-8">
                @csrf

                <!-- ===== STEP 1: Date, Time, Guests ===== -->
                <div x-show="currentStep === 1" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <h2 class="text-xl font-semibold font-serif text-ethio-dark mb-6">Select Date & Time</h2>

                    <div class="space-y-5">
                        <!-- Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('public.date') }} <span
                                    class="text-red-500">*</span></label>
                            <input type="date" x-model="form.date" name="date" min="{{ date('Y-m-d') }}" required
                                @change="checkAvailability()"
                                class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold">
                            @error('date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Time Slot Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('public.time') }} <span
                                    class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach($timeSlots as $slot)
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="timeslot_id" value="{{ $slot->id }}"
                                            x-model="form.timeslot_id" @change="checkAvailability()" class="sr-only peer">
                                        <div class="border-2 rounded-lg p-3 text-center transition
                                                        peer-checked:border-ethio-maroon peer-checked:bg-ethio-maroon/5
                                                        border-gray-200 hover:border-ethio-gold"
                                            :class="availability['{{ $slot->id }}'] !== undefined && availability['{{ $slot->id }}'] === 0 ? 'opacity-40 cursor-not-allowed' : ''">
                                            <p class="font-semibold text-sm text-gray-800">{{ $slot->label }}</p>
                                            <template x-if="availability['{{ $slot->id }}'] !== undefined">
                                                <p class="text-xs mt-0.5"
                                                    :class="availability['{{ $slot->id }}'] > 5 ? 'text-green-600' : (availability['{{ $slot->id }}'] > 0 ? 'text-yellow-600' : 'text-red-500')">
                                                    <span
                                                        x-text="availability['{{ $slot->id }}'] === 0 ? 'Full' : availability['{{ $slot->id }}'] + ' left'"></span>
                                                </p>
                                            </template>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('timeslot_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Guest Count -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Table For <span
                                    class="text-red-500">*</span></label>
                            <select x-model="form.guest_count" name="guest_count" required
                                class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold">
                                <option value="">Select guests</option>
                                @for($i = 1; $i <= 30; $i++)
                                    <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Person' : 'People' }}</option>
                                @endfor
                            </select>
                            @error('guest_count')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Seating Preference -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-1">{{ __('public.seating_preference') }}</label>
                            <select name="booking_type" x-model="form.booking_type"
                                class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold">
                                <option value="TABLE">{{ __('public.general_dining') }}</option>
                                <option value="PRIVATE_ROOM">{{ __('public.private_room') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="button" @click="nextStep()"
                            :disabled="!form.date || !form.timeslot_id || !form.guest_count"
                            class="bg-ethio-maroon text-white font-semibold px-8 py-3 rounded-lg hover:bg-opacity-90 transition shadow disabled:opacity-40 disabled:cursor-not-allowed">
                            Continue →
                        </button>
                    </div>
                </div>

                <!-- ===== STEP 2: Customer Details ===== -->
                <div x-show="currentStep === 2" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-x-4"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <h2 class="text-xl font-semibold font-serif text-ethio-dark mb-6">Your Details</h2>

                    <!-- Summary Card -->
                    <div
                        class="bg-ethio-maroon/5 border border-ethio-maroon/20 rounded-lg p-4 mb-6 text-sm text-ethio-dark space-y-1">
                        <p><strong>Date:</strong> <span x-text="formatDate(form.date)"></span></p>
                        <p><strong>Time:</strong> <span x-text="selectedSlotLabel()"></span></p>
                        <p><strong>Table For:</strong> <span x-text="form.guest_count"></span></p>
                    </div>

                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('public.full_name') }}
                                    <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name" x-model="form.customer_name" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold @error('customer_name') border-red-400 @enderror">
                                @error('customer_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('public.phone_number') }}
                                    <span class="text-red-500">*</span></label>
                                <input type="tel" name="customer_phone" x-model="form.customer_phone" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold @error('customer_phone') border-red-400 @enderror">
                                @error('customer_phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('public.email_address') }}
                                <span class="text-red-500">*</span></label>
                            <input type="email" name="customer_email" x-model="form.customer_email" required
                                class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold @error('customer_email') border-red-400 @enderror">
                            @error('customer_email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-1">{{ __('public.special_requests') }}</label>
                            <textarea name="special_requests" x-model="form.special_requests" rows="3"
                                placeholder="Dietary restrictions, allergies, special occasions..."
                                class="w-full border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:ring-ethio-gold focus:border-ethio-gold"></textarea>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="flex items-start gap-3 pt-2">
                            <input type="checkbox" name="terms_accepted" id="terms_accepted" value="1"
                                x-model="form.terms_accepted" required
                                class="mt-0.5 rounded border-gray-300 text-ethio-maroon focus:ring-ethio-gold">
                            <label for="terms_accepted" class="text-sm text-gray-600">
                                I agree to receive a booking confirmation email. Unconfirmed bookings may be released
                                after 1 hour.
                                I acknowledge that a reservation is not finalised until approved by staff.
                            </label>
                        </div>
                        @error('terms_accepted')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-8 flex justify-between">
                        <button type="button" @click="currentStep = 1"
                            class="text-gray-500 hover:text-gray-700 text-sm font-medium px-4 py-3">
                            ← Back
                        </button>
                        <button type="submit"
                            :disabled="isSubmitting || !form.customer_name || !form.customer_email || !form.customer_phone || !form.terms_accepted"
                            class="bg-ethio-maroon text-white font-semibold px-8 py-3 rounded-lg hover:bg-opacity-90 transition shadow disabled:opacity-40 disabled:cursor-not-allowed flex items-center gap-2">
                            <svg x-show="isSubmitting" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4" />
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                            </svg>
                            <span x-text="isSubmitting ? 'Sending...' : 'Confirm Reservation'"></span>
                        </button>
                    </div>
                </div>

                <!-- Hidden fields that carry Step 1 values when submitting from Step 2 -->
                <input type="hidden" name="date" :value="form.date">
                <input type="hidden" name="timeslot_id" :value="form.timeslot_id">
                <input type="hidden" name="guest_count" :value="form.guest_count">
                <input type="hidden" name="booking_type" :value="form.booking_type">
            </form>
        </div>
    </div>

    <script>
        function reservationForm() {
            return {
                currentStep: 1,
                isSubmitting: false,
                steps: ['Date & Time', 'Your Details'],
                form: {
                    date: '',
                    timeslot_id: '',
                    guest_count: '',
                    booking_type: 'TABLE',
                    customer_name: '',
                    customer_email: '',
                    customer_phone: '',
                    special_requests: '',
                    terms_accepted: false,
                },
                availability: {},
                slotLabels: @json($timeSlots->pluck('label', 'id')),

                nextStep() {
                    if (this.form.date && this.form.timeslot_id && this.form.guest_count) {
                        this.currentStep = 2;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const d = new Date(dateStr + 'T00:00:00');
                    return d.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                },

                selectedSlotLabel() {
                    return this.form.timeslot_id ? (this.slotLabels[this.form.timeslot_id] || '') : '';
                },

                async checkAvailability() {
                    if (!this.form.date || !this.form.timeslot_id) return;
                    try {
                        const url = `{{ route('reserve.availability') }}?date=${this.form.date}&timeslot_id=${this.form.timeslot_id}`;
                        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const data = await res.json();
                        this.availability[this.form.timeslot_id] = data.available;
                    } catch (e) { }
                },

                // Fetch availability for all slots for the selected date
                async checkAllAvailability() {
                    if (!this.form.date) return;
                    @foreach($timeSlots as $slot)
                        try {
                            const url = `{{ route('reserve.availability') }}?date=${this.form.date}&timeslot_id={{ $slot->id }}`;
                            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                            const data = await res.json();
                            this.availability['{{ $slot->id }}'] = data.available;
                            this.availability = { ...this.availability };
                        } catch (e) { }
                    @endforeach
            },

                submitForm(event) {
                    this.isSubmitting = true;
                    event.target.submit();
                }
            }
        }
    </script>
</x-public-layout>