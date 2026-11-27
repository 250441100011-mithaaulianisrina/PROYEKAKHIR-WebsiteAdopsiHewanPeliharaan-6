<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk | AnimalFriends</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        @keyframes afFloatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-7px) rotate(1.5deg); }
        }
        @keyframes afFloatReverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(6px) rotate(-1.5deg); }
        }
        .af-anim-float { animation: afFloatSlow 4.5s ease-in-out infinite; }
        .af-anim-float-rev { animation: afFloatReverse 5s ease-in-out infinite; }

        .af-recovery-submit {
            transition: transform 0.22s ease, box-shadow 0.25s ease, filter 0.22s ease !important;
        }
        .af-recovery-submit:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 14px 28px rgba(25, 48, 39, 0.28), 0 0 18px rgba(243, 200, 123, 0.45) !important;
            filter: brightness(1.06);
        }
        .af-pet-sticker {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .af-pet-sticker:hover {
            transform: scale(1.08) translateY(-4px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.35), 0 0 20px rgba(243, 200, 123, 0.55) !important;
        }
        .af-forgot-bg-img {
            position: absolute;
            inset: 0;
            background-image: url("{{ asset('images/hero-animalfriends.jpg') }}");
            background-size: cover;
            background-position: center;
            opacity: 0.72;
        }
        .af-forgot-bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(155deg, rgba(21, 40, 32, 0.86) 0%, rgba(25, 48, 39, 0.58) 52%, rgba(74, 20, 40, 0.78) 100%);
        }
        .af-security-box {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 16px;
            background: linear-gradient(135deg, #fdf8ee 0%, #faf0dc 100%);
            border: 1px solid #e4cfa7;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            font-size: 12px;
            color: #4a3723;
            line-height: 1.5;
        }
        .af-back-home-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 999px;
            background: #fdf8ee;
            color: #193027;
            border: 1px solid #dfcaa4;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(25, 48, 39, 0.06);
            transition: transform 0.22s ease, background 0.22s ease, color 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .af-back-home-btn:hover {
            transform: translateY(-2px);
            background: #193027;
            color: #f3c87b;
            border-color: #193027;
            box-shadow: 0 10px 22px rgba(25, 48, 39, 0.22), 0 0 14px rgba(243, 200, 123, 0.35);
        }
    </style>
</head>
<body class="auth-page login-page">

    <main class="auth-shell">

        {{-- PANEL KIRI: FORM LOGIN --}}
        <section class="auth-form-panel" style="position:relative;overflow:hidden;">
            <div style="position:absolute;top:-16px;right:-14px;opacity:0.06;color:#193027;pointer-events:none;" aria-hidden="true">
                <x-cute-animal-svg name="paw-heart" size="130" />
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <a href="{{ url('/') }}" class="auth-brand">
                    <span class="auth-brand-mark">A</span>

                    <span class="auth-brand-text">
                        <span class="auth-brand-name">
                            Animal<span>Friends</span>
                        </span>
                        <span class="auth-brand-caption">THE ART OF CARING</span>
                    </span>
                </a>

                <a href="{{ route('home') }}" class="af-back-home-btn">
                    <x-lucide-icon name="home" size="14" />
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <div class="auth-form-content">

                <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;">
                    <div class="af-anim-float" style="flex-shrink:0;">
                        <x-cute-animal-svg name="happy-pets" size="68" />
                    </div>
                    <div>
                        <div class="auth-eyebrow" style="margin-bottom:4px;">
                            <span class="auth-eyebrow-line"></span>
                            WELCOME BACK TO ANIMALFRIENDS
                        </div>
                        <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#fef3c7;color:#78350f;font-size:11px;font-weight:700;border:1px solid #f59e0b44;">
                            <x-lucide-icon name="paw-print" size="12" />
                            <span>Portal Masuk Sahabat Satwa</span>
                        </span>
                    </div>
                </div>

                <h1 class="auth-heading">
                    Senang melihatmu <em>kembali.</em>
                </h1>

                <p class="auth-description">
                    Masuk ke akunmu dan lanjutkan perjalanan penuh kasih
                    untuk membantu setiap hewan menemukan rumah yang tepat.
                </p>

                {{-- STATUS --}}
                @if (session('status'))
                    <div class="auth-alert auth-alert-success" role="status" style="border-radius:16px;padding:14px 16px;">
                        <span class="auth-alert-icon" style="display:inline-flex;align-items:center;justify-content:center;">
                            <x-lucide-icon name="check" size="15" />
                        </span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- INFO REDIRECT --}}
                @if (session('info'))
                    <div class="auth-alert auth-alert-success" role="status" style="background:#fdf8ee;border-color:#e8d39c;color:#1b342a;border-radius:16px;padding:14px 16px;">
                        <span class="auth-alert-icon" style="background:#1b342a;color:#f3c87b;display:inline-flex;align-items:center;justify-content:center;">
                            <x-lucide-icon name="info" size="15" />
                        </span>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                {{-- ERROR LOGIN --}}
                @if ($errors->any())
                    <div class="auth-alert auth-alert-error" role="alert" style="border-radius:16px;padding:14px 16px;">
                        <span class="auth-alert-icon" style="display:inline-flex;align-items:center;justify-content:center;">
                            <x-lucide-icon name="alert-circle" size="15" />
                        </span>
                        <div>
                            <strong style="display:block;margin-bottom:2px;">Login belum berhasil.</strong>
                            <span>Periksa kembali email dan password yang kamu masukkan.</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="auth-field">
                        <label for="email" class="auth-label">
                            Alamat Email
                            <span>*</span>
                        </label>

                        <div class="auth-input-wrap">
                            <span class="auth-input-icon" style="display:inline-flex;align-items:center;justify-content:center;">
                                <x-lucide-icon name="mail" size="16" />
                            </span>

                            <input
                                id="email"
                                class="auth-input @error('email') is-invalid @enderror"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@gmail.com"
                                required
                                autofocus
                                autocomplete="username"
                                aria-describedby="email-error"
                            >
                        </div>

                        @error('email')
                            <p class="auth-error-message" id="email-error">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                    <div class="auth-field">
                        <label for="password" class="auth-label">
                            Password
                            <span>*</span>
                        </label>

                        <div class="auth-input-wrap">
                            <span class="auth-input-icon" style="display:inline-flex;align-items:center;justify-content:center;">
                                <x-lucide-icon name="lock" size="16" />
                            </span>

                            <input
                                id="password"
                                class="auth-input @error('password') is-invalid @enderror"
                                type="password"
                                name="password"
                                placeholder="Masukkan password kamu"
                                required
                                autocomplete="current-password"
                                aria-describedby="password-error"
                            >

                            <button
                                type="button"
                                class="auth-password-toggle"
                                data-password-toggle="password"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >
                                <span class="password-toggle-text">Lihat</span>
                            </button>
                        </div>

                        @error('password')
                            <p class="auth-error-message" id="password-error">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- REMEMBER ME & FORGOT PASSWORD --}}
                    <div class="auth-form-options">
                        <label class="auth-remember">
                            <input
                                id="remember"
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            <span class="auth-custom-checkbox"></span>
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="auth-forgot">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    {{-- SUBMIT --}}
                    <button type="submit" class="auth-submit af-recovery-submit" style="display:inline-flex;align-items:center;justify-content:center;gap:10px;width:100%;">
                        <span style="line-height:1;">Masuk ke Akun</span>
                        <span class="auth-submit-arrow" style="display:inline-flex;align-items:center;justify-content:center;line-height:1;transform:translateY(0);">
                            <x-lucide-icon name="arrow-up-right" size="16" />
                        </span>
                    </button>

                    <div class="af-security-box">
                        <x-cute-animal-svg name="cat" size="34" style="flex-shrink:0;" />
                        <div>
                            <strong style="color:#193027;display:block;margin-bottom:2px;">Akses Aman untuk Semua Peran</strong>
                            Gunakan fitur <strong>Ingat saya</strong> pada perangkat pribadi agar sesi login tetap tersimpan dengan aman.
                        </div>
                    </div>

                    <div class="auth-divider">
                        <span></span>
                        <p>SELAMAT DATANG KEMBALI</p>
                        <span></span>
                    </div>

                    <p class="auth-switch">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}">Daftar sekarang</a>
                    </p>
                </form>

            </div>

            <div class="auth-form-footer">
                <span>&copy; {{ date('Y') }} AnimalFriends. All Rights Reserved.</span>
                <span>Made with <span class="auth-footer-heart">&hearts;</span> for every life</span>
            </div>

        </section>

        {{-- PANEL KANAN: VISUAL PENUH FOTO & ILUSTRASI HEWAN LUCU --}}
        <aside class="auth-visual-panel" style="position:relative;overflow:hidden;">
            <div class="af-forgot-bg-img"></div>
            <div class="af-forgot-bg-overlay"></div>

            <div class="auth-visual-top" style="position:relative;z-index:5;">
                <span class="auth-visual-label">A COMMUNITY BUILT ON COMPASSION</span>
                <span class="auth-visual-number" style="display:inline-flex;align-items:center;gap:6px;">
                    <x-lucide-icon name="heart" size="14" />
                    <span>02 / 02</span>
                </span>
            </div>

            {{-- Kolase Foto Hewan Lucu Mengambang --}}
            <div style="position:relative;z-index:5;display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;margin:10px 0;">
                <div class="af-pet-sticker af-anim-float" style="width:94px;height:94px;border-radius:24px;overflow:hidden;border:3px solid #f3c87b;box-shadow:0 10px 24px rgba(0,0,0,0.3);background:#fff;">
                    <img src="{{ asset('images/chat/chat-welcome-cat.jpg') }}" alt="Kucing Lucu AnimalFriends" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="af-pet-sticker af-anim-float-rev" style="width:110px;height:110px;border-radius:28px;overflow:hidden;border:3px solid #f3c87b;box-shadow:0 12px 28px rgba(0,0,0,0.35);background:#fff;">
                    <img src="{{ asset('images/chat/chat-helper-dog.jpg') }}" alt="Anjing Ceria AnimalFriends" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="af-pet-sticker af-anim-float" style="width:94px;height:94px;border-radius:24px;overflow:hidden;border:3px solid #f3c87b;box-shadow:0 10px 24px rgba(0,0,0,0.3);background:#fff;">
                    <img src="{{ asset('images/chat/chat-empty-pets.jpg') }}" alt="Sahabat Satwa AnimalFriends" style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>

            {{-- Stiker SVG Hewan Lucu --}}
            <div style="position:relative;z-index:5;display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:8px;">
                <span class="af-pet-sticker" style="padding:5px;border-radius:999px;background:rgba(255,255,255,0.14);backdrop-filter:blur(4px);border:1px solid rgba(243,200,123,0.4);">
                    <x-cute-animal-svg name="cat" size="38" />
                </span>
                <span class="af-pet-sticker" style="padding:5px;border-radius:999px;background:rgba(255,255,255,0.14);backdrop-filter:blur(4px);border:1px solid rgba(243,200,123,0.4);">
                    <x-cute-animal-svg name="dog" size="38" />
                </span>
                <span class="af-pet-sticker" style="padding:5px;border-radius:999px;background:rgba(255,255,255,0.14);backdrop-filter:blur(4px);border:1px solid rgba(243,200,123,0.4);">
                    <x-cute-animal-svg name="rabbit" size="38" />
                </span>
                <span class="af-pet-sticker" style="padding:5px;border-radius:999px;background:rgba(255,255,255,0.14);backdrop-filter:blur(4px);border:1px solid rgba(243,200,123,0.4);">
                    <x-cute-animal-svg name="bird" size="38" />
                </span>
                <span class="af-pet-sticker" style="padding:5px;border-radius:999px;background:rgba(255,255,255,0.14);backdrop-filter:blur(4px);border:1px solid rgba(243,200,123,0.4);">
                    <x-cute-animal-svg name="turtle" size="38" />
                </span>
            </div>

            <div class="auth-visual-content" style="position:relative;z-index:5;">
                <span class="auth-visual-kicker">
                    <x-lucide-icon name="sparkles" size="13" />
                    <span>EVERY PAW DESERVES A HOME</span>
                </span>

                <h2>
                    A little love<br>
                    can change <em>everything.</em>
                </h2>

                <p>
                    Setiap hewan punya cerita. Setiap pertemuan punya arti.
                    Terima kasih sudah menjadi bagian dari perjalanan
                    untuk menemukan rumah yang penuh kasih.
                </p>

                <div class="auth-visual-quote">
                    <span class="auth-quote-mark">&ldquo;</span>
                    <div>
                        <p>Adopt with love. Choose compassion.</p>
                        <span>THE ANIMALFRIENDS PROMISE</span>
                    </div>
                </div>
            </div>

            <div class="auth-visual-bottom" style="position:relative;z-index:5;">
                <span>LOVE STARTS HERE</span>
                <span class="auth-visual-bottom-line"></span>
                <span>ANIMALFRIENDS</span>
            </div>

        </aside>

    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
@include('layouts.partials.form-validation')
</body>
</html>
