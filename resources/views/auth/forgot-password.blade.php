<x-guest-layout title="Lupa kata sandi">
    <h1 class="text-3xl font-extrabold">Lupa kata sandi?</h1>
    <p class="mb-8 mt-2 text-sm leading-relaxed text-ink-soft">Masukkan email akunmu. Kami kirim tautan untuk membuat kata sandi baru.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="btn-primary w-full py-3">Kirim tautan reset</button>
        <a href="{{ route('login') }}" class="block text-center text-sm font-semibold text-ink-soft hover:text-ink">Kembali ke halaman masuk</a>
    </form>
</x-guest-layout>
