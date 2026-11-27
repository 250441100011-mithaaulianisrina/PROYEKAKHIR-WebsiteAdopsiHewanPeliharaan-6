{{-- PUBLIC FOOTER & KONTAK --}}
<footer class="footer af-footer" id="kontak">
    <div class="af-footer-top-line" aria-hidden="true"></div>
    <div class="af-footer-glow af-footer-glow-1" aria-hidden="true"></div>
    <div class="af-footer-glow af-footer-glow-2" aria-hidden="true"></div>
    <div class="af-footer-watermark" aria-hidden="true">
        <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="34" cy="36" r="10" fill="currentColor"/>
            <circle cx="60" cy="25" r="11" fill="currentColor"/>
            <circle cx="86" cy="36" r="10" fill="currentColor"/>
            <circle cx="96" cy="58" r="8.5" fill="currentColor"/>
            <path d="M60 47C44 47 32 58 32 73C32 87 45 96 60 103C75 96 88 87 88 73C88 58 76 47 60 47Z" fill="currentColor"/>
        </svg>
    </div>

    <div class="footer-main">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="brand brand-footer af-brand" aria-label="Beranda AnimalFriends">
                <span class="brand-symbol af-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11" cy="11.5" r="2.7" fill="#233D32"/>
                        <circle cx="18" cy="8.8" r="2.9" fill="#233D32"/>
                        <circle cx="25" cy="11.5" r="2.7" fill="#233D32"/>
                        <circle cx="28.2" cy="17.2" r="2.3" fill="#8B5E3C"/>
                        <path d="M18 14.5C13.8 14.5 10.6 17.5 10.6 21.4C10.6 25.1 14.2 27.6 18 29.4C21.8 27.6 25.4 25.1 25.4 21.4C25.4 17.5 22.2 14.5 18 14.5Z" fill="#233D32"/>
                        <path d="M18 25.2C16.1 24.1 14.6 22.7 14.6 21C14.6 19.9 15.4 19.1 16.4 19.1C17.1 19.1 17.7 19.5 18 20.1C18.3 19.5 18.9 19.1 19.6 19.1C20.6 19.1 21.4 19.9 21.4 21C21.4 22.7 19.9 24.1 18 25.2Z" fill="#E8B980"/>
                    </svg>
                </span>
                <span class="brand-wordmark">
                    <span class="brand-animal">Animal</span><span class="brand-friends">Friends</span>
                </span>
            </a>

            <p>
                Platform perantara adopsi hewan peliharaan yang mempertemukan
                pemilik atau penyelamat hewan dengan calon adopter yang bertanggung jawab.
            </p>

            <div class="footer-contact-list">
                @if(config('animalfriends.contact_email'))
                    <a href="mailto:{{ config('animalfriends.contact_email') }}" class="af-footer-contact-item">
                        <x-social-brand-icon name="email" size="15" />
                        <span>{{ config('animalfriends.contact_email') }}</span>
                    </a>
                @endif

                @if(config('animalfriends.whatsapp'))
                    <a href="https://wa.me/{{ config('animalfriends.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="af-footer-contact-item">
                        <x-social-brand-icon name="whatsapp" size="15" />
                        <span>{{ config('animalfriends.whatsapp_label') ?: '+62 823-2297-0113' }}</span>
                    </a>
                @endif

                @if(config('animalfriends.website_url'))
                    <a href="{{ config('animalfriends.website_url') }}" target="_blank" rel="noopener noreferrer" class="af-footer-contact-item">
                        <x-social-brand-icon name="website" size="15" />
                        <span>{{ config('animalfriends.website_label') }}</span>
                    </a>
                @else
                    <a href="{{ route('home') }}" class="af-footer-contact-item">
                        <x-social-brand-icon name="website" size="15" />
                        <span>{{ config('animalfriends.website_label') }}</span>
                    </a>
                @endif
            </div>

            <div class="footer-social" aria-label="Media Sosial AnimalFriends">
                @php
                    $socials = [
                        ['key' => 'instagram', 'icon' => 'instagram', 'label' => 'Instagram AnimalFriends'],
                        ['key' => 'twitter',   'icon' => 'twitter',   'label' => 'X (Twitter) AnimalFriends'],
                        ['key' => 'facebook',  'icon' => 'facebook',  'label' => 'Facebook AnimalFriends'],
                        ['key' => 'tiktok',    'icon' => 'tiktok',    'label' => 'TikTok AnimalFriends'],
                        ['key' => 'youtube',   'icon' => 'youtube',   'label' => 'YouTube AnimalFriends'],
                    ];
                @endphp
                @foreach($socials as $social)
                    @if(config('animalfriends.' . $social['key']))
                        <a href="{{ config('animalfriends.' . $social['key']) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="af-social-btn af-social-{{ $social['icon'] }}"
                           aria-label="{{ $social['label'] }}"
                           title="{{ $social['label'] }}">
                            <x-social-brand-icon :name="$social['icon']" size="17" />
                        </a>
                    @endif
                @endforeach
                @if(config('animalfriends.whatsapp'))
                    <a href="https://wa.me/{{ config('animalfriends.whatsapp') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="af-social-btn af-social-whatsapp"
                       aria-label="WhatsApp AnimalFriends"
                       title="WhatsApp AnimalFriends">
                        <x-social-brand-icon name="whatsapp" size="17" />
                    </a>
                @endif
                @if(config('animalfriends.contact_email'))
                    <a href="mailto:{{ config('animalfriends.contact_email') }}"
                       class="af-social-btn af-social-email"
                       aria-label="Email AnimalFriends"
                       title="Email AnimalFriends">
                        <x-social-brand-icon name="email" size="17" />
                    </a>
                @endif
            </div>
        </div>

        <div class="footer-column">
            <h4>NAVIGASI</h4>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('public.announcements.index') }}">Cari Hewan</a>
            <a href="{{ route('partners.public') }}">Mitra</a>
            <a href="{{ route('articles.public') }}">Artikel</a>
            <a href="{{ route('faqs.public') }}">FAQ</a>
            <a href="{{ route('home') }}#kontak">Kontak</a>
        </div>

        <div class="footer-column">
            <h4>BERPARTISIPASI</h4>
            <a href="{{ route('member.animals.create') }}">Promosikan Hewan</a>
            <a href="{{ route('public.announcements.index') }}">Ajukan Adopsi</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard Saya</a>
            @else
                <a href="{{ route('register') }}">Daftar Member</a>
                <a href="{{ route('login') }}">Masuk Akun</a>
            @endauth
        </div>

        <div class="footer-column">
            <h4>INFORMASI</h4>
            <a href="{{ route('home') }}#tentang">Tentang Kami</a>
            <a href="{{ route('home') }}#panduan">Cara Adopsi</a>
            <a href="{{ route('articles.public') }}">Panduan Perawatan</a>
            <a href="{{ route('faqs.public') }}">Pertanyaan Umum</a>
        </div>
    </div>

    {{-- AREA KEDUA FOOTER: KOMITMEN ANIMALFRIENDS --}}
    <div class="af-footer-commitment-band" aria-label="Komitmen Kami">
        <div class="af-footer-commitment-inner">
            <div class="af-commitment-title">
                <span class="af-commitment-eyebrow">KOMITMEN KAMI</span>
                <p>Prinsip yang selalu kami jaga di setiap proses adopsi.</p>
            </div>
            <div class="af-commitment-items">
                <div class="af-commitment-item">
                    <span class="af-commitment-icon" aria-hidden="true">
                        <x-lucide-icon name="paw-print" size="18" />
                    </span>
                    <div>
                        <strong>Adopsi Bertanggung Jawab</strong>
                        <span>Mengutamakan kesiapan &amp; kasih sayang adopter.</span>
                    </div>
                </div>
                <div class="af-commitment-item">
                    <span class="af-commitment-icon" aria-hidden="true">
                        <x-lucide-icon name="shield-check" size="18" />
                    </span>
                    <div>
                        <strong>Proses Terverifikasi</strong>
                        <span>Setiap pengumuman dan pengajuan melalui peninjauan.</span>
                    </div>
                </div>
                <div class="af-commitment-item">
                    <span class="af-commitment-icon" aria-hidden="true">
                        <x-lucide-icon name="heart" size="18" />
                    </span>
                    <div>
                        <strong>Setiap Kehidupan Berharga</strong>
                        <span>Menghubungkan hewan dengan keluarga yang tepat.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© {{ date('Y') }} AnimalFriends. Platform Perantara Adopsi Hewan.</span>
        <span style="display:inline-flex;align-items:center;gap:6px;">
            <span>EVERY PAW MATTERS.</span>
            <x-lucide-icon name="paw-print" size="14" />
        </span>
    </div>
</footer>
