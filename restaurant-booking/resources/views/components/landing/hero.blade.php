@props(['settings', 'heroSlides'])

@php
    $locale = app()->getLocale();
@endphp

<div class="relative bg-ethio-dark overflow-hidden min-h-[90vh] flex items-center" x-data="{
        activeSlide: 0,
        slides: {{ $heroSlides->isNotEmpty() ? 'true' : 'false' }},
        total: {{ $heroSlides->count() }},
        init() {
            if (this.total > 1) {
                setInterval(() => { this.activeSlide = (this.activeSlide + 1) % this.total; }, 6000);
            }
        }
     }">

    {{-- ---- Hero Background Slides (CMS driven) ---- --}}
    @if($heroSlides->isNotEmpty())
        @foreach($heroSlides as $index => $slide)
            <div class="absolute inset-0 z-0 transition-opacity duration-1000"
                :class="activeSlide === {{ $index }} ? 'opacity-100' : 'opacity-0'">
                @if($slide->type === 'video')
                    <video src="{{ $slide->path }}" autoplay muted loop playsinline class="w-full h-full object-cover"></video>
                @else
                    <img src="{{ $slide->path }}" alt="Hero Slide {{ $index + 1 }}" class="w-full h-full object-cover"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-ethio-dark via-ethio-dark/75 to-ethio-dark/30"></div>
            </div>
        @endforeach
    @elseif($settings->hero_image_url)
        <div class="absolute inset-0 z-0">
            <img src="{{ $settings->hero_image_url }}" alt="Habesha Eats Restaurant" class="w-full h-full object-cover"
                loading="eager">
            <div class="absolute inset-0 bg-gradient-to-r from-ethio-dark via-ethio-dark/80 to-transparent"></div>
        </div>
    @else
        <div class="absolute inset-0 z-0 bg-gradient-to-br from-ethio-dark to-black"></div>
    @endif

    {{-- ---- Slide Dots Navigation ---- --}}
    @if($heroSlides->count() > 1)
        <div class="absolute bottom-20 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            @foreach($heroSlides as $index => $slide)
                <button @click="activeSlide = {{ $index }}"
                    :class="activeSlide === {{ $index }} ? 'bg-ethio-gold w-6' : 'bg-white/40 hover:bg-white/70 w-2'"
                    class="h-2 rounded-full transition-all duration-300">
                </button>
            @endforeach
        </div>
    @endif

    {{-- ---- Hero Content ---- --}}
    <div class="max-w-7xl mx-auto w-full relative z-10 px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div x-data="{ shown: false }" x-intersect.once="shown = true" class="sm:text-center lg:text-left">

            <div class="transition-all duration-1000 ease-out transform"
                :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">

                <h1
                    class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl font-serif {{ $locale === 'am' ? 'font-amharic sm:leading-tight md:leading-tight lg:leading-tight' : '' }}">
                    @if($locale === 'am')
                        <span
                            class="block text-ethio-gold">{{ $settings->hero_title_am ?: __('public.hero_title_2') }}</span>
                    @else
                        <span class="block">{{ $settings->hero_title_en ?: __('public.hero_title_1') }}</span>
                    @endif
                </h1>

                <p
                    class="mt-4 text-base sm:mt-5 sm:text-xl sm:max-w-xl sm:mx-auto md:mt-6 lg:mx-0 backdrop-blur-sm bg-black/10 p-3 rounded-lg border-l-4 border-ethio-gold text-white {{ $locale === 'am' ? 'font-amharic leading-relaxed' : '' }}">
                    @if($locale === 'am')
                        {{ $settings->hero_subtitle_am ?: __('public.hero_subtitle') }}
                    @else
                        {{ $settings->hero_subtitle_en ?: __('public.hero_subtitle') }}
                    @endif
                </p>

                <div class="mt-8 sm:mt-10 sm:flex sm:justify-center lg:justify-start gap-4">
                    <div class="rounded-md shadow group">
                        <a href="{{ route('reserve.show') }}"
                            class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-semibold rounded-md text-white bg-ethio-maroon overflow-hidden relative md:py-4 md:text-lg transition-all hover:shadow-xl transform hover:-translate-y-1">
                            <span class="relative z-10">{{ __('public.book_table') }}</span>
                            <div
                                class="absolute inset-0 h-full w-full bg-white/20 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left ease-out duration-300">
                            </div>
                        </a>
                    </div>
                    <div class="mt-3 sm:mt-0">
                        <a href="{{ route('menu') }}"
                            class="w-full flex items-center justify-center px-8 py-3 border-2 border-ethio-gold text-base font-semibold rounded-md text-ethio-gold bg-transparent hover:bg-ethio-gold hover:text-ethio-dark md:py-4 md:text-lg transition-all shadow-[0_0_15px_rgba(234,179,8,0.2)] hover:shadow-[0_0_20px_rgba(234,179,8,0.5)] transform hover:-translate-y-1">
                            {{ __('public.our_menu') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce hidden sm:block z-10">
        <svg class="w-6 h-6 text-ethio-gold/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</div>