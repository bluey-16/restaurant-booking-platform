<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Habesha Eats') }} - {{ __('public.hero_title_2') }}</title>
    @php
        $settings = \App\Models\SiteSetting::firstOrCreate([], []);
        $seoTitle = $settings->seo_title ?: config('app.name', 'Habesha Eats') . ' - ' . __('public.hero_title_2');
        $seoDesc = $settings->seo_description ?: __('public.hero_subtitle');
        $ogImage = $settings->hero_image_url ?: url('/images/og-image.jpg');
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">

    <!-- Canonical and Hreflang Tags -->
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}?lang=en" />
    <link rel="alternate" hreflang="am" href="{{ url()->current() }}?lang=am" />
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}" />

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Favicon -->
    @if($settings->logo_url)
        <link rel="icon" href="{{ $settings->logo_url }}" type="image/x-icon">
    @endif

    <!-- JSON-LD Structured Data Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Restaurant",
      "name": "{{ app()->getLocale() === 'am' ? 'ሀበሻ ኢትስ' : config('app.name', 'Habesha Eats') }}",
      "image": "{{ $ogImage }}",
      "@id": "{{ url('/') }}",
      "url": "{{ url('/') }}",
      "telephone": "{{ $settings->contact_phone ?? '+251 911 234 567' }}",
      "menu": "{{ route('menu') }}",
      "servesCuisine": "Ethiopian",
      "acceptsReservations": "True",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $settings->address_en ?? '123 African Avenue' }}",
        "addressLocality": "Addis Ababa",
        "addressRegion": "Addis Ababa",
        "addressCountry": "ET"
      },
      "openingHours": "{{ $settings->opening_hours ?? 'Mo-Su 11:00-22:00' }}"
    }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js (comes with Breeze via Vite, this is just ensuring it's available in global scope if needed) -->
</head>

<body class="font-sans antialiased bg-stone-50 text-ethio-dark selection:bg-ethio-gold selection:text-white">

    <!-- Navigation Bar -->
    <nav x-data="{ open: false }" class="bg-white sticky top-0 z-50 shadow-sm border-b border-ethio-gold/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-ethio-maroon">
                            {{ app()->getLocale() === 'am' ? 'ሀበሻ ኢትስ' : config('app.name', 'Habesha Eats') }}
                        </a>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-ethio-gold transition text-sm font-semibold uppercase tracking-wider">{{ __('public.home') }}</a>
                    <a href="{{ route('menu') }}"
                        class="text-gray-700 hover:text-ethio-gold transition text-sm font-semibold uppercase tracking-wider">{{ __('public.menu') }}</a>
                    <a href="{{ route('home') }}#book"
                        class="bg-ethio-maroon hover:bg-opacity-90 text-white transition text-sm font-semibold uppercase tracking-wider px-6 py-2.5 rounded-sm shadow-md">{{ __('public.book_table') }}</a>

                    <!-- Language Switcher -->
                    <div class="flex items-center space-x-2 border-l pl-4 border-gray-200">
                        <a href="{{ route('lang.switch', 'en') }}"
                            class="{{ app()->getLocale() == 'en' ? 'text-ethio-maroon font-bold' : 'text-gray-500 hover:text-gray-700' }} text-sm uppercase">EN</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('lang.switch', 'am') }}"
                            class="{{ app()->getLocale() == 'am' ? 'text-ethio-maroon font-bold' : 'text-gray-500 hover:text-gray-700' }} text-sm uppercase">AM</a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="-me-2 flex items-center sm:hidden space-x-4">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('lang.switch', 'en') }}"
                            class="{{ app()->getLocale() == 'en' ? 'text-ethio-maroon font-bold' : 'text-gray-500' }} text-sm uppercase">EN</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('lang.switch', 'am') }}"
                            class="{{ app()->getLocale() == 'am' ? 'text-ethio-maroon font-bold' : 'text-gray-500' }} text-sm uppercase">AM</a>
                    </div>
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div :class="{'block': open, 'hidden': ! open}"
            class="hidden sm:hidden bg-white border-b absolute w-full shadow-lg">
            <div class="pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}"
                    class="block w-full ps-3 pe-4 py-2 text-start text-base font-medium text-gray-700 hover:text-ethio-maroon hover:bg-gray-50 focus:outline-none focus:bg-gray-50 transition duration-150 ease-in-out">{{ __('public.home') }}</a>
                <a href="{{ route('menu') }}"
                    class="block w-full ps-3 pe-4 py-2 text-start text-base font-medium text-gray-700 hover:text-ethio-maroon hover:bg-gray-50 focus:outline-none focus:bg-gray-50 transition duration-150 ease-in-out">{{ __('public.menu') }}</a>
                <a href="{{ route('home') }}#book"
                    class="block w-full ps-3 pe-4 py-2 text-start text-base font-bold text-ethio-maroon hover:bg-gray-50 focus:outline-none focus:bg-gray-50 transition duration-150 ease-in-out">{{ __('public.book_table') }}</a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-ethio-maroon text-white mt-16 border-t-4 border-ethio-gold">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-serif font-semibold mb-4 text-ethio-gold">
                        {{ app()->getLocale() === 'am' ? 'ሀበሻ ኢትስ' : config('app.name', 'Habesha Eats') }}
                    </h3>
                    <p class="text-sm text-gray-300">{{ __('public.hero_subtitle') }}</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">{{ __('public.location') }}</h3>
                    <p class="text-sm text-gray-300 mb-2">123 African Avenue</p>
                    <p class="text-sm text-gray-300 mb-2">Addis Ababa, Ethiopia</p>
                    <p class="text-sm text-gray-300">contact@habeshaeats.com</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">{{ __('public.hours') }}</h3>
                    <p class="text-sm text-gray-300 mb-2">Mon - Thu: 11am - 10pm</p>
                    <p class="text-sm text-gray-300 mb-2">Fri - Sat: 11am - 11pm</p>
                    <p class="text-sm text-gray-300">Sunday: {{ __('public.closed') }}</p>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-white/10 text-center text-sm text-gray-400">
                &copy; {{ date('Y') }} {{ config('app.name', 'Habesha Eats') }}. {{ __('public.all_rights_reserved') }}
            </div>
        </div>
    </footer>
</body>

</html>