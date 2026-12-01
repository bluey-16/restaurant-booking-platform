@php $settings = \App\Models\SiteSetting::first(); @endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — {{ $settings->restaurant_name ?? config('app.name', 'Habesha Eats') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-950 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6">
        <!-- Brand Header -->
        <div class="text-center mb-10">
            @if(!empty($settings->logo_url))
                <img src="{{ asset($settings->logo_url) }}" alt="Restaurant Logo" class="h-16 mx-auto mb-4 object-contain">
            @else
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-ethio-maroon mb-4 shadow-lg">
                    <svg class="w-8 h-8 text-ethio-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            @endif
            <h1 class="text-2xl font-bold text-white" style="font-family: 'Playfair Display', serif;">
                {{ $settings->restaurant_name ?? 'Habesha Eats' }}
            </h1>
            <p class="text-gray-400 text-sm mt-1">Admin Portal — Secure Access</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-8 shadow-2xl">
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-sm text-green-400">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-500/10 border border-red-500/20 rounded-lg text-sm text-red-400">
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-ethio-gold focus:ring-1 focus:ring-ethio-gold">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                    <input type="password" name="password" required autocomplete="current-password"
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-ethio-gold focus:ring-1 focus:ring-ethio-gold">
                </div>
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-sm text-gray-400">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-white/20 bg-white/5 text-ethio-gold focus:ring-ethio-gold">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-ethio-gold hover:text-yellow-400 transition">Forgot password?</a>
                    @endif
                </div>
                <button type="submit"
                    class="w-full bg-ethio-maroon hover:bg-red-800 text-white font-semibold py-3 rounded-lg transition duration-200 text-sm tracking-wide">
                    Sign In to Admin Panel
                </button>
            </form>
        </div>

        <p class="text-center text-gray-600 text-xs mt-8">
            &copy; {{ date('Y') }} {{ $settings->restaurant_name ?? 'Habesha Eats' }}. All rights reserved.
        </p>
    </div>
</body>

</html>