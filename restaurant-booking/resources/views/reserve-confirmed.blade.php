<x-public-layout>
    <div class="max-w-2xl mx-auto px-4 py-16 text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-3xl font-extrabold font-serif text-ethio-dark mb-3">Reservation Confirmed</h1>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-lg p-8 text-left space-y-6 mt-8">
            <div class="text-gray-700 leading-relaxed text-center sm:text-left">
                <p>Dear Guest,</p>
                <p class="mt-2">Your reservation has been successfully confirmed.</p>
                <p>Thank you for booking with us.</p>
                <p class="mt-3 text-sm text-gray-500 italic">Please note that your table remains subject to availability
                    conditions and arrival time policy.</p>
            </div>

            <div class="border-t pt-6 grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6">
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Full Name</h3>
                    <p class="text-lg font-medium text-gray-800 mt-1">{{ $booking->customer_name }}</p>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Date and time</h3>
                    <p class="text-lg font-medium text-gray-800 mt-1">
                        {{ \Carbon\Carbon::parse($booking->date)->format('D j M Y') }}
                        {{ \Carbon\Carbon::parse($booking->time_slot)->format('H:i') }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Table For</h3>
                    <p class="text-lg font-medium text-gray-800 mt-1">{{ $booking->guest_count }}</p>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Reference number</h3>
                    <p class="text-2xl font-bold font-mono text-ethio-maroon mt-1">{{ $booking->reference_code }}</p>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('reserve.show') }}"
                class="inline-flex items-center justify-center gap-2 bg-ethio-maroon text-white font-semibold px-8 py-3.5 rounded-xl hover:bg-opacity-90 transition shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Make Another Reservation
            </a>
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 bg-gray-100 text-gray-700 font-semibold px-8 py-3.5 rounded-xl hover:bg-gray-200 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                </svg>
                Checkout Our Website
            </a>
        </div>
    </div>
</x-public-layout>