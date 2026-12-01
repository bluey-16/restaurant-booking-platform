@props(['news'])
@php
    $locale = app()->getLocale();
@endphp
@if($news->isNotEmpty())
    <div class="py-24 bg-gray-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center" x-data="{ shown: false }" x-intersect.once.margin.-100px="shown = true">
                <h2 class="text-base text-ethio-gold font-semibold tracking-wide uppercase transition-all duration-700 transform"
                    :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                    Happenings
                </h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl font-serif transition-all duration-700 delay-100 transform"
                    :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                    What's New at Habesha Eats
                </p>
            </div>

            <div class="mt-16 grid gap-8 lg:grid-cols-3 max-w-lg mx-auto lg:max-w-none">
                @foreach($news as $index => $item)
                    <div x-data="{ shown: false }" x-intersect.once.margin.-50px="shown = true"
                        class="flex flex-col rounded-2xl shadow-lg overflow-hidden bg-white hover:shadow-2xl transition-all duration-500 transform group"
                        :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-16 opacity-0'"
                        style="transition-delay: {{ $index * 150 }}ms">

                        <div class="flex-shrink-0 relative overflow-hidden h-48 md:h-64">
                            @if($item->image_url)
                                <img class="h-full w-full object-cover transform group-hover:scale-105 transition-transform duration-700"
                                    src="{{ $item->image_url }}" alt="{{ $item->title_en }}" loading="lazy">
                            @else
                                <div class="h-full w-full bg-ethio-green/10 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-ethio-green/30" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                </div>
                            @endif
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                        </div>

                        <div class="flex-1 p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-ethio-gold">
                                    <time
                                        datetime="{{ $item->created_at->format('Y-m-d') }}">{{ $item->created_at->format('M j, Y') }}</time>
                                </p>
                                <a href="{{ route('news.show', $item) }}" class="block mt-2">
                                    <p
                                        class="text-xl font-semibold text-gray-900 group-hover:text-ethio-maroon transition-colors {{ $locale === 'am' ? 'font-amharic' : '' }}">
                                        {{ $locale === 'am' && $item->title_am ? $item->title_am : $item->title_en }}
                                    </p>
                                    <p
                                        class="mt-3 text-base text-gray-500 line-clamp-3 {{ $locale === 'am' ? 'font-amharic' : '' }}">
                                        {{ strip_tags($locale === 'am' && $item->content_am ? $item->content_am : $item->content_en) }}
                                    </p>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif