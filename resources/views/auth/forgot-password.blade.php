<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Lupa Password | AnimalFriends</title>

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
            margin-top: 18px;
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
    </style>
</head>
<body class="auth-page login-page">

    <main class="auth-shell">

        {{-- PANEL KIRI: FORMULIR LUPA PASSWORD --}}
        <section class="auth-form-panel" style="position:relative;overflow:hidden;">
            <div style="position:absolute;top:-16px;right:-14px;opacity:0.06;color:#193027;pointer-events:none;" aria-hidden="true">
                <x-cute-animal-svg name="paw-heart" size="130" />
            </div>

            <a href="{{ url('/') }}" class="auth-brand">
                <span class="auth-brand-mark">A</span>
                <span class="auth-brand-text">
                    <span class="auth-brand-name">
                        Animal<span>Friends</span>
                    </span>
                    <span class="auth-brand-caption">THE ART OF CARING</span>
                </span>
            </a>

            <div class="auth-form-content">

                <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;">
                    <div class="af-anim-float" style="flex-shrink:0;">
                        <x-cute-animal-svg name="happy-pets" size="68" />
                    </div>
                    <div>
                        <div class="auth-eyebrow" style="margin-bottom:4px;">
                            <span class="auth-eyebrow-line"></span>
                            PEMULIHAN AKUN ANIMALFRIENDS
                        </div>
                        <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#fef3c7;color:#78350f;font-size:11px;font-weight:700;border:1px solid #f59e0b44;">
                            <x-lucide-icon name="key-round" size="12" />
                            <span>Bantuan Reset Password</span>
                        </span>
                    </div>
                </div>

                <h1 class="auth-heading">
                    Lupa password <em>akunmu?</em>
                </h1>

                <p class="auth-description">
                    Tenang, sahabat berbulu kami siap membantu! Masukkan alamat email yang terdaftar di AnimalFriends dan kami akan mengirimkan tautan aman untuk membuat password baru.
                </p>

                {{-- STATUS BERHASIL --}}
                @if (session('status'))
                    <div class="auth-alert auth-alert-success" role="status" style="border-radius:16px;padding:14px 16px;">
                        <span class="auth-alert-icon" style="display:inline-flex;align-items:center;justify-content:center;">
                            <x-lucide-icon name="mail-check" size="15" />
                        </span>
                        <div>
                            <strong style="display:block;margin-bottom:2px;">Email Reset Terkirim!</strong>
                            <span>{{ session('status') }}</span>
                        </div>
                    </div>
                @endif

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="auth-alert auth-alert-error" role="alert" style="border-radius:16px;padding:14px 16px;">
                        <span class="auth-alert-icon" style="display:inline-flex;align-items:center;justify-content:center;">
                            <x-lucide-icon name="alert-circle" size="15" />
                        </span>
                        <div>
                            <strong style="display:block;margin-bottom:2px;">Permintaan belum berhasil.</strong>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                    @csrf

                    <div class="auth-field">
                        <label for="email" class="auth-label">
                            Alamat Email Terdaftar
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
                                placeholder="contoh: nama@gmail.com"
                                required
                                autofocus
                                autocomplete="email"
                            >
                        </div>

                        @error('email')
                            <p class="auth-error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="auth-submit af-recovery-submit" style="display:inline-flex;align-items:center;justify-content:center;gap:10px;width:100%;">
                        <span style="line-height:1;">Kirim Tautan Reset Password</span>
                        <span class="auth-submit-arrow" style="display:inline-flex;align-items:center;justify-content:center;line-height:1;transform:translateY(0);">
                            <x-lucide-icon name="send" size="16" />
                        </span>
                    </button>

                    <div class="af-security-box">
                        <x-cute-animal-svg name="cat" size="34" style="flex-shrink:0;" />
                        <div>
                            <strong style="color:#193027;display:block;margin-bottom:2px;">Aman &amp; Terenkripsi</strong>
                            Tautan reset berlaku <strong>60 menit</strong>, hanya dapat dipakai 1 kali, dan berfungsi untuk semua akun (Member, Petugas, &amp; Super Admin).
                        </div>
                    </div>

                    <div class="auth-divider">
                        <span></span>
                        <p>INGAT PASSWORDMU?</p>
                        <span></span>
                    </div>

                    <p class="auth-switch">
                        <a href="{{ route('login') }}" style="display:inline-flex;align-items:center;gap:6px;">
                            <x-lucide-icon name="arrow-left" size="14" />
                            <span>Kembali ke Halaman Masuk</span>
                        </a>
                    </p>
                </form>
            </div>

            <div class="auth-form-footer">
                <span>&copy; {{ date('Y') }} AnimalFriends</span>
                <span>Made with <span class="auth-footer-heart">&hearts;</span> for every life</span>
            </div>
        </section>

        {{-- PANEL KANAN: VISUAL PENUH FOTO & ILUSTRASI HEWAN LUCU --}}
        <aside class="auth-visual-panel" style="position:relative;overflow:hidden;">
            <div class="af-forgot-bg-img"></div>
            <div class="af-forgot-bg-overlay"></div>

            <div class="auth-visual-top" style="position:relative;z-index:5;">
                <span class="auth-visual-label">SAHABAT SELALU MENUNGGUMU</span>
                <span class="auth-visual-number" style="display:inline-flex;align-items:center;gap:6px;">
                    <x-lucide-icon name="shield-check" size="14" />
                    <span>SAFE RECOVERY</span>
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
                    <span>SELALU TERHUBUNG DENGAN MEREKA</span>
                </span>

                <h2>
                    Setiap sahabat<br>
                    menanti <em>kepulanganmu.</em>
                </h2>

                <p>
                    Jangan khawatir jika lupa kata sandi. Hanya butuh beberapa detik untuk memulihkan akun dan kembali merawat serta menemukan keluarga bagi satwa tercinta.
                </p>

                <div class="auth-visual-quote">
                    <span class="auth-quote-mark">&ldquo;</span>
                    <div>
                        <p>Every paw matters, every return brings hope.</p>
                        <span>ANIMALFRIENDS CARE TEAM</span>
                    </div>
                </div>
            </div>

            <div class="auth-visual-bottom" style="position:relative;z-index:5;">
                <span>SECURE RECOVERY</span>
                <span class="auth-visual-bottom-line"></span>
                <span>ANIMALFRIENDS</span>
            </div>
        </aside>

    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
@include('layouts.partials.form-validation')
</body>
</html>
