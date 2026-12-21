<x-guest-layout title="Konfirmasi kata sandi">
    <h1 class="text-3xl font-extrabold">Konfirmasi kata sandi</h1>
    <p class="mb-8 mt-2 text-sm leading-relaxed text-ink-soft">Ini area yang aman. Masukkan kata sandimu sekali lagi untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <button type="submit" class="btn-primary w-full py-3">Konfirmasi</button>
    </form>
</x-guest-layout>
