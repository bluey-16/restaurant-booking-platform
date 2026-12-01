@props(['settings'])

<div class="bg-white py-24 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" x-data="{ shown: false }" x-intersect.once="shown = true">
            <h2 class="text-ethio-maroon font-semibold tracking-wide text-sm uppercase transition-all duration-700 transform"
                :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                Visit Us
            </h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl font-serif transition-all duration-700 delay-100 transform"
                :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                Located in the Heart of the City
            </p>
        </div>

        <div class="mt-16 flex flex-col lg:flex-row gap-12 bg-gray-50 rounded-3xl overflow-hidden shadow-xl border border-gray-100"
            x-data="{ shown: false }" x-intersect.once="shown = true">
            <!-- Text Content -->
            <div class="p-8 lg:p-12 lg:w-1/3 flex flex-col justify-center transition-all duration-1000 transform delay-200"
                :class="shown ? 'translate-x-0 opacity-100' : '-translate-x-8 opacity-0'">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 font-serif">Contact Information</h3>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="shrink-0 text-ethio-gold mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-900 font-medium">Address</p>
                            <p class="text-gray-500 mt-1">{{ $settings->address_en ?? '123 Addis Ababa St, Ethiopia' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="shrink-0 text-ethio-gold mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-900 font-medium">Phone</p>
                            <p class="text-gray-500 mt-1">{{ $settings->contact_phone ?? '+251 911 234 567' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="shrink-0 text-ethio-gold mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-900 font-medium">Opening Hours</p>
                            <p class="text-gray-500 mt-1">
                                {{ $settings->opening_hours ?? 'Mon-Sun: 11:00 AM - 10:00 PM' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-200">
                    <a href="{{ route('reserve.show') }}"
                        class="w-full inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-ethio-dark hover:bg-black transition-colors">
                        Book a Table Now
                    </a>
                </div>
            </div>

            <!-- Map View -->
            <div class="lg:w-2/3 h-96 lg:h-auto min-h-[400px] relative transition-all duration-1000 transform delay-400"
                :class="shown ? 'translate-x-0 opacity-100' : 'translate-x-8 opacity-0'">
                @if($settings->google_maps_embed)
                    <div
                        class="w-full h-full [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0 h-full absolute inset-0 grayscale-[20%] hover:grayscale-0 transition-all duration-500">
                        {!! $settings->google_maps_embed !!}
                    </div>
                @else
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500 absolute inset-0">
                        Map Embed Not Configured
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>