@props(['settings', 'storySlides'])

@php
    $locale = app()->getLocale();
@endphp

<div class="py-24 relative overflow-hidden bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-16 items-center">

            {{-- ---- Left Side: Story Carousel (CMS-driven) ---- --}}
            <div class="w-full lg:w-1/2 relative"
                 x-data="{
                    activeSlide: 0,
                    total: {{ $storySlides->count() }},
                    shown: false,
                    init() {
                        if (this.total > 1) {
                            setInterval(() => { this.activeSlide = (this.activeSlide + 1) % this.total; }, 5000);
                        }
                    }
                 }"
                 x-intersect.once.margin.-100px="shown = true">

                <div class="transition-all duration-1000 transform"
                     :class="shown ? 'translate-x-0 opacity-100' : '-translate-x-12 opacity-0'">

                    <!-- Decorative accents -->
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-ethio-green/10 rounded-full blur-xl"></div>
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-ethio-red/10 rounded-full blur-xl"></div>

                    @if($storySlides->isNotEmpty())
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white aspect-[4/3]">
                            {{-- Slides --}}
                            @foreach($storySlides as $index => $slide)
                                <div class="absolute inset-0 transition-opacity duration-700"
                                     :class="activeSlide === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                                    <img src="{{ $slide->image_path }}"
                                         alt="{{ $locale === 'am' ? ($slide->title_am ?: $slide->title_en) : $slide->title_en }}"
                                         class="w-full h-full object-cover"
                                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                                    @if($locale === 'am' ? ($slide->title_am || $slide->text_am) : ($slide->title_en || $slide->text_en))
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent flex items-end p-6 text-white">
                                            @if($locale === 'am' && $slide->title_am)
                                                <p class="font-amharic text-lg font-semibold drop-shadow">{{ $slide->title_am }}</p>
                                            @elseif($slide->title_en)
                                                <p class="font-serif text-lg font-semibold italic drop-shadow">{{ $slide->title_en }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            {{-- Dot Navigation --}}
                            @if($storySlides->count() > 1)
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex gap-1.5">
                                    @foreach($storySlides as $index => $slide)
                                        <button @click="activeSlide = {{ $index }}"
                                                :class="activeSlide === {{ $index }} ? 'bg-ethio-gold w-5' : 'bg-white/50 hover:bg-white/80 w-2'"
                                                class="h-2 rounded-full transition-all duration-300 shadow-sm">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition-transform duration-500">
                            <img src="https://images.unsplash.com/photo-1574656360341-3b7c80521ab2?q=80&w=1000&auto=format&fit=crop"
                                alt="Ethiopian Coffee Ceremony" class="w-full h-auto object-cover aspect-[4/3]" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end">
                                <div class="p-6 text-white font-serif italic text-lg opacity-90 backdrop-blur-sm bg-black/20 w-full">
                                    Experience the true essence of hospitality.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ---- Right Side: Static Story Text ---- --}}
            <div class="w-full lg:w-1/2" x-data="{ shown: false }" x-intersect.once.margin.-100px="shown = true">
                <div class="transition-all duration-1000 delay-200 transform"
                    :class="shown ? 'translate-x-0 opacity-100' : 'translate-x-12 opacity-0'">
                    <h2 class="text-ethio-gold font-semibold tracking-wide text-sm uppercase mb-2">Our Heritage</h2>
                    <h3 class="text-3xl sm:text-4xl font-extrabold font-serif text-gray-900 mb-6">A Tradition of Taste and Togetherness</h3>

                    <div class="prose prose-lg text-gray-600 space-y-4 {{ $locale === 'am' ? 'font-amharic text-right text-base leading-relaxed' : '' }}">
                        @if($locale === 'am')
                            @if($settings->story_text_am)
                                <p class="leading-relaxed">{{ $settings->story_text_am }}</p>
                            @else
                                <p class="leading-relaxed">{{ __('public.story_text') }}</p>
                            @endif
                        @else
                            @if($settings->story_text_en)
                                <p class="leading-relaxed">{{ $settings->story_text_en }}</p>
                            @else
                                <p class="leading-relaxed">{{ __('public.story_text') }}</p>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>