<x-guest-layout title="Masuk">
    <h1 class="text-3xl font-extrabold">Masuk ke Thriftory</h1>
    <p class="mb-8 mt-2 text-sm text-ink-soft">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-denim underline underline-offset-4">Daftar gratis</a></p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ busy: false, show: false }" @submit="busy = true">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@student.ums.ac.id" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Kata sandi" />
                @if (Route::has('password.request'))
                    <a class="mb-1.5 text-sm font-semibold text-denim hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <div class="relative">
                <x-text-input id="password" ::type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="pr-16" />
                <button type="button" @click="show = ! show" class="absolute inset-y-0 right-3 text-sm font-semibold text-ink-soft hover:text-ink" x-text="show ? 'Sembunyi' : 'Lihat'">Lihat</button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2.5 text-sm text-ink-soft">
            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-line text-denim focus:ring-denim">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" :disabled="busy" class="btn-primary w-full py-3">Masuk</button>
    </form>
</x-guest-layout>
