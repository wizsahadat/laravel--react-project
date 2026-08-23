<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MediCare Pharmacy — For Better Health</title>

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

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/main.jsx'])
</head>
<body class="font-dm bg-mist text-ink antialiased">
    <div id="root"></div>
</body>
</html>
