<x-public-layout>
    @php
        $locale = app()->getLocale();
    @endphp
    @section('meta_title', ($locale === 'am' && $news->title_am ? $news->title_am : $news->title_en) . ' - ' . ($settings->restaurant_name ?? 'Habesha Eats'))

    @section('content')
    <main class="pt-24 pb-16 bg-white min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb & Back -->
            <div class="mb-8">
                <a href="{{ route('home') }}#news"
                    class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-ethio-maroon transition font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    {{ $locale === 'am' ? 'ወደ ዋናው ገጽ ተመለስ' : 'Home' }}
                </a>
            </div>

            <!-- Article Header -->
            <article>
                <header class="mb-10 text-center">
                    <p class="text-ethio-gold font-semibold tracking-wide uppercase text-sm mb-3">
                        <time
                            datetime="{{ $news->published_at ? $news->published_at->format('Y-m-d') : $news->created_at->format('Y-m-d') }}">
                            {{ $news->published_at ? $news->published_at->format('F j, Y') : $news->created_at->format('F j, Y') }}
                        </time>
                    </p>
                    <h1
                        class="text-4xl sm:text-5xl font-extrabold text-gray-900 font-serif leading-tight {{ $locale === 'am' ? 'font-amharic' : '' }}">
                        {{ $locale === 'am' && $news->title_am ? $news->title_am : $news->title_en }}
                    </h1>
                </header>

                <!-- Featured Image -->
                @if($news->image_url)
                    <div class="rounded-3xl overflow-hidden shadow-2xl mb-12 aspect-video w-full bg-gray-100">
                        <img src="{{ $news->image_url }}" alt="{{ $news->title_en }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <!-- Article Content -->
                <div
                    class="prose prose-lg sm:prose-xl prose-ethio max-w-none mx-auto text-gray-700 leading-relaxed {{ $locale === 'am' ? 'font-amharic text-right' : '' }}">
                    {!! $locale === 'am' && $news->content_am ? $news->content_am : $news->content_en !!}
                </div>
            </article>

            <!-- Related News -->
            @if($related->isNotEmpty())
                <div class="mt-20 pt-16 border-t border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-900 font-serif mb-8 text-center">
                        {{ $locale === 'am' ? 'ተጨማሪ ዜናዎች' : 'More Happenings' }}
                    </h3>
                    <div class="grid gap-8 md:grid-cols-3">
                        @foreach($related as $item)
                            <a href="{{ route('news.show', $item) }}" class="group block h-full">
                                <div
                                    class="rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 h-full flex flex-col transition-all duration-300 hover:shadow-xl hover:bg-white hover:-translate-y-1">
                                    <div class="aspect-[3/2] overflow-hidden bg-gray-200">
                                        @if($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title_en }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full bg-ethio-green/10 flex items-center justify-center">
                                                <svg class="w-8 h-8 text-ethio-green/30" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-5 flex-1 flex flex-col">
                                        <p class="text-xs font-semibold text-ethio-gold mb-2 uppercase tracking-wide">
                                            {{ $item->published_at ? $item->published_at->format('M j, Y') : $item->created_at->format('M j, Y') }}
                                        </p>
                                        <h4
                                            class="text-lg font-bold text-gray-900 mb-2 group-hover:text-ethio-maroon transition-colors line-clamp-2 {{ $locale === 'am' ? 'font-amharic' : '' }}">
                                            {{ $locale === 'am' && $item->title_am ? $item->title_am : $item->title_en }}
                                        </h4>
                                        <p
                                            class="text-sm text-gray-500 line-clamp-2 {{ $locale === 'am' ? 'font-amharic' : '' }}">
                                            {{ strip_tags($locale === 'am' && $item->content_am ? $item->content_am : $item->content_en) }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </main>
</x-public-layout>