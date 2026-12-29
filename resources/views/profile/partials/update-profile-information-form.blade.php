<header>
    <h2 class="text-lg font-bold">Data diri</h2>
    <p class="mt-1 text-sm text-ink-soft">Nama dan nomor WhatsApp membantu pembeli dan penjual saling menghubungi setelah pesanan dikonfirmasi.</p>
</header>

<div>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="mt-2 text-sm text-ink-soft">
                    Email belum diverifikasi.
                    <button form="send-verification" class="font-semibold text-denim underline underline-offset-4">Kirim ulang tautan verifikasi</button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-ok">Tautan verifikasi baru sudah dikirim ke emailmu.</p>
                @endif
            @endif
        </div>

        <div>
            <x-input-label for="phone" value="Nomor WhatsApp (opsional)" />
            <x-text-input id="phone" name="phone" type="tel" inputmode="tel" :value="old('phone', $user->phone)" placeholder="08123456789" autocomplete="tel" />
            <p class="hint">Hanya terlihat oleh pengguna yang sudah login.</p>
            <x-input-error :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" :disabled="busy" class="btn-primary">Simpan</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm font-semibold text-ok">Tersimpan.</p>
            @endif
        </div>
    </form>
</div>
