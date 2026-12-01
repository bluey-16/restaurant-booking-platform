<div class="bg-ethio-maroon" x-data="{ shown: false }" x-intersect.once="shown = true">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between transition-all duration-1000 transform"
        :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl font-serif">
            <span class="block">Ready for an unforgettable dining experience?</span>
            <span class="block text-ethio-gold">Reserve your table today.</span>
        </h2>
        <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
            <div class="inline-flex rounded-md shadow">
                <a href="{{ route('reserve.show') }}"
                    class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-semibold rounded-md text-ethio-maroon bg-white hover:bg-gray-50 shadow-xl transition-all transform hover:-translate-y-1 hover:shadow-2xl active:scale-95">
                    {{ __('public.book_table') }}
                    <svg class="ml-2 w-5 h-5 text-ethio-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>