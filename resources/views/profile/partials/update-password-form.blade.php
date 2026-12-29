<header>
    <h2 class="text-lg font-bold">Kata sandi</h2>
    <p class="mt-1 text-sm text-ink-soft">Gunakan kata sandi yang panjang dan acak agar akunmu tetap aman.</p>
</header>

<form method="post" action="{{ route('password.update') }}" class="space-y-5" x-data="{ busy: false }" @submit="busy = true">
    @csrf
    @method('put')

    <div>
        <x-input-label for="update_password_current_password" value="Kata sandi saat ini" />
        <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />
    </div>

    <div>
        <x-input-label for="update_password_password" value="Kata sandi baru" />
        <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password')" />
    </div>

    <div>
        <x-input-label for="update_password_password_confirmation" value="Ulangi kata sandi baru" />
        <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
    </div>

    <div class="flex items-center gap-4">
        <button type="submit" :disabled="busy" class="btn-primary">Ganti kata sandi</button>

        @if (session('status') === 'password-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)" class="text-sm font-semibold text-ok">Tersimpan.</p>
        @endif
    </div>
</form>
