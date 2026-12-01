<x-public-layout>
    <!-- Header -->
    <div class="relative bg-ethio-maroon py-16 sm:py-24">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-30"></div>
            <!-- Placeholder for header background pattern/image -->
            <div class="absolute inset-0 bg-ethio-dark/60 mix-blend-overlay"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl font-serif">
                {{ __('public.our_menu') }}
            </h1>
            <p class="mt-4 max-w-3xl mx-auto text-xl text-gray-300">
                {{ __('public.menu_subtitle') }}
            </p>
        </div>
    </div>

    <!-- Menu Sections -->
    <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">

        @if($categories->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">{{ __('public.menu_empty') }}</p>
            </div>
        @else
            <div class="space-y-16">
                @foreach($categories as $category)
                    @if($category->menuItems->where('is_available', true)->count() > 0)
                        <section aria-labelledby="category-{{ $category->id }}-heading">
                            <h2 id="category-{{ $category->id }}-heading"
                                class="text-3xl font-bold font-serif text-ethio-dark mb-8 border-b-2 border-ethio-gold inline-block pb-2">
                                {{ $category->name_en }}
                                @if($category->name_am)
                                    <span class="text-xl text-gray-400 font-normal ml-3 font-sans">{{ $category->name_am }}</span>
                                @endif
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-10 gap-x-8">
                                @foreach($category->menuItems->where('is_available', true) as $item)
                                    <div
                                        class="group relative bg-white border border-gray-100 rounded-lg shadow-sm hover:shadow-md transition-shadow p-6 flex flex-col h-full">

                                        @if($item->image_url)
                                            <div class="aspect-w-3 aspect-h-2 rounded-md overflow-hidden bg-gray-100 mb-4 h-48">
                                                <img src="{{ $item->image_url }}" alt="{{ $item->name_en }}"
                                                    class="object-center object-cover group-hover:opacity-90 transition-opacity w-full h-full">
                                            </div>
                                        @endif

                                        <div class="flex-1">
                                            <div class="flex justify-between items-start mb-2">
                                                <h3 class="text-lg font-bold text-gray-900">
                                                    {{ $item->name_en }}
                                                </h3>
                                                <span class="ml-4 text-lg font-medium text-ethio-maroon whitespace-nowrap">
                                                    ${{ number_format($item->price, 2) }}
                                                </span>
                                            </div>

                                            @if($item->name_am)
                                                <p class="text-sm font-medium text-gray-400 mb-3">{{ $item->name_am }}</p>
                                            @endif

                                            <p class="text-sm text-gray-600 line-clamp-3">
                                                {{ $item->description_en }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="mt-20 text-center">
            <div class="mt-20 text-center">
                <p class="text-gray-500 mb-6 italic">{{ __('public.menu_notice') }}</p>
                <a href="{{ route('home') }}#book"
                    class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-md text-white bg-ethio-maroon hover:bg-opacity-90 transition-colors shadow-lg">
                    {{ __('public.book_table_now') }}
                </a>
            </div>
        </div>
</x-public-layout>