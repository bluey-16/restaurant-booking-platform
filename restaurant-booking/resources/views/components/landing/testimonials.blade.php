@props(['testimonials'])

@php
    $locale = app()->getLocale();
@endphp

@if($testimonials->isNotEmpty())
    <div class="bg-ethio-dark py-24 relative overflow-hidden backdrop-blur-md">
        <!-- Decorative SVG -->
        <div class="absolute inset-y-0 right-0 max-w-full opacity-5 pointer-events-none">
            <svg fill="currentColor" viewBox="0 0 100 100" class="h-full transform scale-150 -translate-x-1/2"
                preserveAspectRatio="none">
                <polygon points="50,0 100,0 50,100 0,100" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center" x-data="{ shown: false }" x-intersect.once="shown = true">
                <h2 class="text-ethio-gold font-semibold tracking-wide text-sm uppercase transition-all duration-700 transform"
                    :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                    Testimonials
                </h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-white sm:text-4xl font-serif transition-all duration-700 delay-100 transform"
                    :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                    What Our Guests Say
                </p>
            </div>

            <div class="mt-16 relative">
                <!-- Utilizing a simple CSS scroll snap grid instead of a heavy JS carousel for performance -->
                <div class="flex overflow-x-auto pb-8 gap-6 snap-x snap-mandatory hide-scrollbars no-scrollbar"
                    style="scroll-behavior: smooth; -ms-overflow-style: none; scrollbar-width: none;">
                    @foreach($testimonials as $index => $item)
                        <div class="snap-center shrink-0 w-80 sm:w-96" x-data="{ shown: false }"
                            x-intersect.once="shown = true">
                            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-8 h-full flex flex-col justify-between transition-all duration-500 hover:bg-white/15 transform hover:-translate-y-2 relative"
                                :class="shown ? 'scale-100 opacity-100' : 'scale-95 opacity-0'"
                                style="transition-delay: {{ $index * 100 }}ms">

                                <!-- Quote mark -->
                                <div class="absolute top-6 right-6 text-ethio-gold opacity-20">
                                    <svg class="h-12 w-12" fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                                        <path
                                            d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                                    </svg>
                                </div>

                                <div
                                    class="relative z-10 text-gray-200 italic mb-8 {{ $locale === 'am' ? 'font-amharic text-sm leading-loose' : '' }}">
                                    @if($locale === 'am' && $item->content_am)
                                        "{{ $item->content_am }}"
                                    @else
                                        "{{ $item->content_en }}"
                                    @endif
                                </div>

                                <div class="mt-auto flex items-center gap-4 relative z-10 border-t border-white/10 pt-6">
                                    @if($item->avatar_url)
                                        <img src="{{ $item->avatar_url }}" alt="{{ $item->client_name }}"
                                            class="w-12 h-12 rounded-full object-cover border-2 border-ethio-gold/50"
                                            loading="lazy">
                                    @else
                                        <div
                                            class="w-12 h-12 rounded-full bg-ethio-gold flex items-center justify-center text-ethio-dark font-bold text-lg">
                                            {{ substr($item->client_name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-base font-bold text-white">{{ $item->client_name }}</p>
                                        @php
                                            $role = $locale === 'am' && $item->role_am ? $item->role_am : $item->role_en;
                                        @endphp
                                        @if($role)
                                            <p
                                                class="text-sm text-ethio-gold font-medium {{ $locale === 'am' ? 'font-amharic' : '' }}">
                                                {{ $role }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <style>
                    .no-scrollbar::-webkit-scrollbar {
                        display: none;
                    }
                </style>
            </div>
        </div>
    </div>
@endif