<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AnimalFriends - Platform Adopsi Hewan Peliharaan')</title>

    <meta name="description" content="AnimalFriends membantu mempertemukan pemilik hewan dan calon adopter melalui proses adopsi yang bertanggung jawab.">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public-polish.css') }}">
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <style>
        .af-floating-dash-btn {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, border-color 0.25s ease, filter 0.25s ease !important;
        }
        .af-floating-dash-btn .af-dash-icon {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .af-floating-dash-btn:hover {
            transform: translateY(-4px) scale(1.03);
            border-color: rgba(243, 200, 123, 0.92) !important;
            filter: brightness(1.08);
        }
        .af-floating-dash-btn:hover .af-dash-icon {
            transform: scale(1.12) rotate(-4deg);
        }
        .af-floating-dash-btn:active {
            transform: translateY(-1px) scale(0.99);
        }
        .af-dash-super-admin:hover {
            box-shadow: 0 16px 36px rgba(23, 45, 37, 0.45), 0 0 24px rgba(243, 200, 123, 0.45) !important;
        }
        .af-dash-petugas:hover {
            box-shadow: 0 16px 36px rgba(15, 30, 61, 0.48), 0 0 24px rgba(96, 165, 250, 0.38), 0 0 14px rgba(243, 200, 123, 0.35) !important;
        }
        .af-dash-member:hover {
            box-shadow: 0 16px 36px rgba(91, 24, 52, 0.48), 0 0 24px rgba(244, 114, 182, 0.4), 0 0 14px rgba(243, 200, 123, 0.38) !important;
        }
    </style>
    @stack('styles')
</head>

<body>

    @auth
        @php
            $authUser = auth()->user();
            $displayName = $authUser->name ?: ($authUser->username ?? 'Pengguna');
        @endphp
        @if ($authUser->hasRole('Super Admin'))
            <div style="position:fixed;bottom:20px;right:20px;z-index:9990;">
                <a href="{{ route('super-admin.dashboard') }}"
                   class="af-floating-dash-btn af-dash-super-admin"
                   style="display:inline-flex;align-items:center;gap:10px;padding:11px 18px;border-radius:999px;background:linear-gradient(135deg,#172d25,#233d32);color:#faf8f4;font-size:13px;font-weight:700;text-decoration:none;border:1px solid rgba(243,200,123,0.48);box-shadow:0 12px 28px rgba(23,45,37,0.34);">
                    <x-lucide-icon name="layout-dashboard" size="16" class="af-dash-icon" style="color:#f3c87b;flex-shrink:0;" />
                    <span>Kembali ke Dashboard {{ $displayName }}</span>
                    <span style="padding:2px 8px;border-radius:999px;background:rgba(243,200,123,0.18);color:#f3c87b;font-size:10px;font-weight:800;letter-spacing:0.4px;text-transform:uppercase;">Super Admin</span>
                </a>
            </div>
        @elseif ($authUser->hasRole('Petugas'))
            <div style="position:fixed;bottom:20px;right:20px;z-index:9990;">
                <a href="{{ route('petugas.dashboard') }}"
                   class="af-floating-dash-btn af-dash-petugas"
                   style="display:inline-flex;align-items:center;gap:10px;padding:11px 18px;border-radius:999px;background:linear-gradient(135deg,#0f1e3d,#1e3a6e);color:#faf8f4;font-size:13px;font-weight:700;text-decoration:none;border:1px solid rgba(243,200,123,0.5);box-shadow:0 12px 28px rgba(15,30,61,0.38);">
                    <x-lucide-icon name="layout-dashboard" size="16" class="af-dash-icon" style="color:#f3c87b;flex-shrink:0;" />
                    <span>Kembali ke Dashboard {{ $displayName }}</span>
                    <span style="padding:2px 8px;border-radius:999px;background:rgba(243,200,123,0.18);color:#f3c87b;font-size:10px;font-weight:800;letter-spacing:0.4px;text-transform:uppercase;">Petugas</span>
                </a>
            </div>
        @elseif ($authUser->hasRole('Member'))
            <div style="position:fixed;bottom:20px;right:20px;z-index:9990;">
                <a href="{{ route('member.dashboard') }}"
                   class="af-floating-dash-btn af-dash-member"
                   style="display:inline-flex;align-items:center;gap:10px;padding:11px 18px;border-radius:999px;background:linear-gradient(135deg,#5b1834,#8b224b);color:#fff7f9;font-size:13px;font-weight:700;text-decoration:none;border:1px solid rgba(243,200,123,0.55);box-shadow:0 12px 28px rgba(91,24,52,0.38);">
                    <x-lucide-icon name="layout-dashboard" size="16" class="af-dash-icon" style="color:#f3c87b;flex-shrink:0;" />
                    <span>Kembali ke Dashboard {{ $displayName }}</span>
                    <span style="padding:2px 8px;border-radius:999px;background:rgba(243,200,123,0.22);color:#f3c87b;font-size:10px;font-weight:800;letter-spacing:0.4px;text-transform:uppercase;">Member</span>
                </a>
            </div>
        @endif
    @endauth

    @yield('content')

    <script src="{{ asset('js/app.js') }}"></script>
    @include('layouts.partials.form-validation')
    @stack('scripts')

</body>
</html>
