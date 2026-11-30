<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AnimalFriends') }} - Platform Adopsi Hewan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|playfair-display:500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @auth
            @if (Auth::user()->hasAnyRole(['Super Admin', 'Petugas']))
                <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" defer></script>
            @endif
        @endauth

        <style>
            :root {
                --forest: #233d32;
                --forest-deep: #172d25;
                --sage: #526d56;
                --gold: #b99a62;
                --cream: #f8f7f2;
                --pearl: #fcfaf5;
            }
            [x-cloak] { display: none !important; }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-[#f6f3eb] text-[#293b31] min-h-full flex flex-col selection:bg-emerald-800 selection:text-white">
        <!-- Universal Confirmation Modal & Toast Notification Components -->
        <x-confirm-modal />
        <x-toast-notification />

        @php
            $useSuperAdminShell = Auth::check() && Auth::user()->hasRole('Super Admin') && !request()->routeIs('home');
            $usePetugasShell    = Auth::check() && Auth::user()->hasRole('Petugas')     && !request()->routeIs('home');
            $useMemberShell     = Auth::check() && Auth::user()->hasRole('Member')      && !request()->routeIs('home');
        @endphp

        @if ($useSuperAdminShell)
            @include('layouts.partials.super-admin-shell', ['slot' => $slot, 'header' => $header ?? null])
        @elseif ($usePetugasShell)
            @include('layouts.partials.petugas-shell', ['slot' => $slot, 'header' => $header ?? null])
        @elseif ($useMemberShell)
            @include('layouts.partials.member-shell', ['slot' => $slot, 'header' => $header ?? null])
        @else
            <div class="min-h-screen flex flex-col">
                @if (!request()->routeIs('home'))
                    @include('layouts.navigation')
                @endif

                @isset($header)
                    <header class="bg-white border-b border-gray-200/80 shadow-sm">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-6">
                    {{ $slot }}
                </main>

                <footer class="mt-auto border-t border-gray-200/60 bg-white/70 py-4 text-center text-xs text-gray-500">
                    <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                        <p>&copy; {{ date('Y') }} <strong>AnimalFriends</strong> — Platform Manajemen &amp; Perantara Adopsi Satwa.</p>
                        <p class="text-gray-400">Setiap kehidupan berharga. Setiap rumah punya cerita.</p>
                    </div>
                </footer>
            </div>
        @endif

        @include('layouts.partials.form-validation')
        @stack('scripts')
    </body>
</html>
