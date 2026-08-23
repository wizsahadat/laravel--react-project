<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MediCare Pharmacy — For Better Health')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        syne: ['Syne', 'sans-serif'],
                        dm: ['DM Sans', 'sans-serif'],
                        serifitalic: ['Instrument Serif', 'serif'],
                    },
                    colors: {
                        emerald: { DEFAULT: '#0d9f6e', dark: '#076b49', light: '#d1fae5' },
                        mist: '#f0fdf8',
                        ink: '#0d1117',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="font-dm bg-mist text-ink antialiased">

@include('partials.navbar')

<main>
    @if (session('success'))
        <div class="max-w-3xl mx-auto mt-4 px-4">
            <div class="bg-emerald-light border border-emerald/30 text-emerald-dark rounded-xl px-4 py-3 text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @yield('content')
</main>

@include('partials.cart-sidebar')
@include('partials.login-modal')
@include('partials.prescription-modal')

<script src="{{ asset('js/app.js') }}"></script>
@yield('scripts')
</body>
</html>
