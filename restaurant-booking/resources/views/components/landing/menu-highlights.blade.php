@props(['highlights'])

@php
    $locale = app()->getLocale();
@endphp

@if($highlights->isNotEmpty())
    <div class="bg-gray-50 py-24 relative overflow-hidden" id="menu-highlights">
        <!-- Decorative background elements -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-ethio-gold/5 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 rounded-full bg-ethio-green/5 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div x-data="{ shown: false }" x-intersect.once.margin.-100px="shown = true"
                class="text-center transition-all duration-700 transform"
                :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
                <h2 class="text-ethio-gold font-semibold tracking-wide uppercase text-sm mb-2">Signature Dishes</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl font-serif">
                    A Taste of Ethiopia
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Discover the vibrant flavors and authentic recipes that make our kitchen special.
                </p>
            </div>

            <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($highlights as $index => $item)
                    <div x-data="{ shown: false }" x-intersect.once.margin.-50px="shown = true"
                        class="flex flex-col bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:border-ethio-gold/30 transition-all duration-500 transform group"
                        :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-16 opacity-0'"
                        style="transition-delay: {{ $index * 100 }}ms">

                        <div class="flex-shrink-0 relative overflow-hidden h-56">
                            @if($item->image_url)
                                <img class="h-full w-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                                    src="{{ $item->image_url }}" alt="{{ $item->name_en }}" loading="lazy">
                            @else
                                <div
                                    class="h-full w-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0V20a2 2 0 01-2 2H4a2 2 0 01-2-2V4a2 2 0 012-2h10.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V16z" />
                                    </svg>
                                </div>
                            @endif
                            <div
                                class="absolute top-4 right-4 bg-white/90 backdrop-blur block px-3 py-1 rounded-full text-sm font-bold text-ethio-dark shadow-sm">
                                ${{ number_format($item->price, 2) }}
                            </div>
                        </div>
                        <div class="flex-1 p-6 flex flex-col justify-between bg-white relative">
                            <div
                                class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-bl from-ethio-gold/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-bl-3xl">
                            </div>
                            <div class="flex-1">
                                <h3
                                    class="text-xl font-semibold text-gray-900 group-hover:text-ethio-maroon transition-colors {{ $locale === 'am' ? 'font-amharic' : '' }}">
                                    {{ $locale === 'am' && $item->name_am ? $item->name_am : $item->name_en }}
                                </h3>
                                @php
                                    $desc = $locale === 'am' && $item->description_am ? $item->description_am : $item->description_en;
                                @endphp
                                @if($desc)
                                    <p
                                        class="mt-3 text-base text-gray-600 line-clamp-3 {{ $locale === 'am' ? 'font-amharic text-sm leading-relaxed' : '' }}">
                                        {{ $desc }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center" x-data="{ shown: false }" x-intersect.once="shown = true"
                :class="shown ? 'opacity-100' : 'opacity-0'" class="transition-opacity duration-1000 delay-300">
                <a href="{{ route('menu') }}"
                    class="inline-flex items-center text-ethio-maroon font-semibold hover:text-ethio-gold transition-colors group">
                    View Full Menu
                    <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
@endif