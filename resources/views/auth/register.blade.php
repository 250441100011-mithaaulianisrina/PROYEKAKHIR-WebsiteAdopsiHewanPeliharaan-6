<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#233d32">

    <title>Daftar | AnimalFriends</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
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
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="auth-register">

    <main class="register-layout">

        <!-- BAGIAN FORM -->
        <section class="register-form-panel">

            <div class="register-form-inner">

                <!-- BRAND & KEMBALI KE BERANDA -->
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                    <a href="{{ url('/') }}" class="register-brand">
                        <span class="register-brand-symbol">A</span>

                        <span class="register-brand-text">
                            Animal<span>Friends</span>
                            <small>The Art of Caring</small>
                        </span>
                    </a>

                    <a href="{{ route('home') }}" class="af-back-home-btn">
                        <x-lucide-icon name="home" size="14" />
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

                <!-- HEADING -->
                <div class="register-heading">
                    <span class="register-eyebrow">
                        <span></span>
                        WELCOME TO OUR COMMUNITY
                    </span>

                    <h1>
                        Mulai Cerita<br>
                        <em>Indah Bersama.</em>
                    </h1>

                    <p>
                        Buat akun AnimalFriends dan jadilah bagian dari
                        komunitas yang peduli terhadap kehidupan hewan.
                        Setiap langkah kecilmu bisa membawa perubahan besar.
                    </p>
                </div>

                <!-- INFO REDIRECT -->
                @if (session('info'))
                    <div class="register-error-summary" role="status" style="background:#fdf8ee;border-color:#e8d39c;color:#1b342a;">
                        <strong>Informasi Akses</strong>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                <!-- ERROR UMUM -->
                @if ($errors->any())
                    <div class="register-error-summary" role="alert">
                        <strong>Registrasi belum berhasil.</strong>
                        <span>Periksa kembali informasi yang kamu masukkan.</span>
                    </div>
                @endif

                <!-- FORM -->
                <form method="POST"
                      action="{{ route('register') }}"
                      class="register-form"
                      id="registerForm">

                    @csrf

                    <!-- NAMA -->
                    <div class="register-field">
                        <label for="name">Nama lengkap</label>

                        <div class="register-input-wrapper">
                            <span class="register-input-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21a7 7 0 0 1 14 0"/>
                                </svg>
                            </span>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                maxlength="255"
                                required
                                autofocus
                                class="@error('name') register-invalid @enderror"
                            >
                        </div>

                        @error('name')
                            <span class="register-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="register-field">
                        <label for="email">Alamat email</label>

                        <div class="register-input-wrapper">
                            <span class="register-input-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="3"/>
                                    <path d="m4 7 8 6 8-6"/>
                                </svg>
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@gmail.com"
                                autocomplete="username"
                                maxlength="255"
                                required
                                class="@error('email') register-invalid @enderror"
                            >
                        </div>

                        @error('email')
                            <span class="register-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="register-field">
                        <label for="password">Kata sandi</label>

                        <div class="register-input-wrapper">
                            <span class="register-input-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    <path d="M12 14v3"/>
                                </svg>
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Buat kata sandi"
                                autocomplete="new-password"
                                required
                                class="@error('password') register-invalid @enderror"
                            >

                            <button
                                type="button"
                                class="register-password-toggle"
                                data-password-target="password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                            >
                                <svg class="eye-open" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                <svg class="eye-closed" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m3 3 18 18"/>
                                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1 0 2-.2 2.9-.5"/>
                                </svg>
                            </button>
                        </div>

                        <div class="register-strength" id="registerStrength" hidden>
                            <div class="register-strength-bars">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="register-strength-text" id="registerStrengthText">
                                Kekuatan kata sandi
                            </div>
                        </div>

                        <div class="register-password-hint">
                            Gunakan kombinasi huruf, angka, dan simbol agar akun lebih aman.
                        </div>

                        @error('password')
                            <span class="register-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="register-field">
                        <label for="password_confirmation">
                            Konfirmasi kata sandi
                        </label>

                        <div class="register-input-wrapper">
                            <span class="register-input-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    <path d="m9 15 2 2 4-4"/>
                                </svg>
                            </span>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Masukkan kembali kata sandi"
                                autocomplete="new-password"
                                required
                                class="@error('password_confirmation') register-invalid @enderror"
                            >

                            <button
                                type="button"
                                class="register-password-toggle"
                                data-password-target="password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                aria-pressed="false"
                            >
                                <svg class="eye-open" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                <svg class="eye-closed" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m3 3 18 18"/>
                                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
                                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1 0 2-.2 2.9-.5"/>
                                </svg>
                            </button>
                        </div>

                        <div class="register-match-message"
                             id="registerMatchMessage"
                             aria-live="polite"></div>

                        @error('password_confirmation')
                            <span class="register-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- PERSETUJUAN -->
                    <div class="register-privacy-note">
                        <span class="register-privacy-icon">♡</span>
                        <p>
                            Informasi akunmu digunakan untuk mendukung
                            pengalaman dan aktivitasmu di AnimalFriends.
                        </p>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="register-submit">
                        <span>Daftar Sekarang</span>
                        <span class="register-submit-arrow">↗</span>
                    </button>

                </form>

                <!-- LOGIN -->
                <div class="register-login">
                    <span>Sudah memiliki akun AnimalFriends?</span>
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </div>

                <!-- FOOTER -->
                <div class="register-footer">
                    <span>ANIMALFRIENDS</span>
                    <span>Made with love for every little life.</span>
                </div>

            </div>
        </section>

        <!-- PANEL FOTO -->
        <aside class="register-visual-panel">

            <div class="register-visual-image"></div>
            <div class="register-visual-overlay"></div>

            <div class="register-visual-border"></div>

            <div class="register-visual-top">
                <span>ANIMALFRIENDS COMMUNITY</span>
                <span>THE ART OF CARING</span>
            </div>

            <div class="register-visual-content">

                <div class="register-visual-badge">
                    <span></span>
                    A HOME FULL OF LOVE
                </div>

                <h2>
                    Because They<br>
                    Deserve a<br>
                    <em>Better World.</em>
                </h2>

                <p>
                    Setiap hewan memiliki cerita, setiap cerita layak
                    mendapatkan kesempatan, dan setiap hati yang peduli
                    dapat menjadi awal dari sebuah perubahan.
                </p>

                <div class="register-visual-divider"></div>

                <div class="register-visual-values">

                    <div>
                        <span class="register-value-icon">♡</span>
                        <strong>Care</strong>
                        <small>with Love</small>
                    </div>

                    <div>
                        <span class="register-value-icon">✧</span>
                        <strong>Protect</strong>
                        <small>Animal Life</small>
                    </div>

                    <div>
                        <span class="register-value-icon">❀</span>
                        <strong>Build</strong>
                        <small>A Kinder World</small>
                    </div>

                </div>

            </div>

            <div class="register-visual-bottom">
                ADOPT WITH LOVE. CHOOSE COMPASSION.
            </div>

        </aside>

    </main>

@include('layouts.partials.form-validation')
</body>
</html>