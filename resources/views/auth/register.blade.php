<x-guest-layout title="Daftar">
    <h1 class="text-3xl font-extrabold">Buat akun Thriftory</h1>
    <p class="mb-8 mt-2 text-sm text-ink-soft">Satu akun untuk membeli dan menjual. Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-denim underline underline-offset-4">Masuk</a></p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ busy: false, show: false }" @submit="busy = true">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@student.ums.ac.id" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <div class="relative">
                <x-text-input id="password" ::type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="new-password" class="pr-16" />
                <button type="button" @click="show = ! show" class="absolute inset-y-0 right-3 text-sm font-semibold text-ink-soft hover:text-ink" x-text="show ? 'Sembunyi' : 'Lihat'">Lihat</button>
            </div>
            <p class="hint">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
            <x-text-input id="password_confirmation" ::type="show ? 'text' : 'password'" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" :disabled="busy" class="btn-primary w-full py-3">Daftar</button>
    </form>
</x-guest-layout>
