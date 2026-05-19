<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($title ?? null) ? $title . ' | Healthcare Mapping System' : 'Healthcare Mapping System' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col lg:flex-row">

            {{-- ── Left panel: landscape hero + branding ────────────────────── --}}
            <div class="relative flex flex-col lg:w-[55%] min-h-[360px] lg:min-h-screen">

                {{-- Background landscape photo --}}
                <div class="absolute inset-0 bg-cover bg-center"
                     style="background-image: url('{{ asset('images/kalinga-1.jpg') }}');"></div>

                {{-- Dark teal overlay --}}
                <div class="absolute inset-0 bg-primary-950 opacity-70"></div>

                {{-- Centered label --}}
                <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-6 py-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight">Healthcare Mapping System</h1>
                    <p class="mt-2 text-sm text-white/60">Luna, Apayao Province</p>
                </div>

            </div>

            {{-- ── Right panel: form + about footer ─────────────────────────── --}}
            <div class="flex-1 flex flex-col px-6 py-10 lg:py-12 bg-white">

                {{-- Form slot --}}
                <div class="flex-1 flex flex-col justify-center items-center">
                    <div class="w-full max-w-sm">
                        {{ $slot }}
                    </div>
                </div>



            </div>

        </div>
    </body>
</html>

