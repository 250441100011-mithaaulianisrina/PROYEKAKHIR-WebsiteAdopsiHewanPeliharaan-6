<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form id="verify-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>
        <button type="button"
                @click="$dispatch('open-confirm-modal', {
                    title: 'Konfirmasi Keluar',
                    identity: '{{ addslashes(auth()->user()->name ?? 'Pengguna') }}',
                    roleLabel: '{{ auth()->user()?->getRoleNames()->first() ?? 'Member' }}',
                    iconName: 'log-out',
                    message: 'Apakah Anda yakin ingin keluar dari akun ini dan mengakhiri sesi Anda?',
                    confirmText: 'Ya, Keluar',
                    cancelText: 'Batal',
                    confirmType: 'danger',
                    roleTheme: '{{ auth()->user()?->hasRole('Super Admin') ? 'super-admin' : (auth()->user()?->hasRole('Petugas') ? 'petugas' : 'member') }}',
                    targetForm: '#verify-logout-form'
                })"
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            {{ __('Log Out') }}
        </button>
    </div>
</x-guest-layout>
