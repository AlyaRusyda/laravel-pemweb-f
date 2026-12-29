<x-guest-layout title="Verifikasi email">
    <h1 class="text-3xl font-extrabold">Cek emailmu</h1>
    <p class="mb-6 mt-2 text-sm leading-relaxed text-ink-soft">Kami sudah mengirim tautan verifikasi ke emailmu. Belum terima? Kami bisa kirim ulang.</p>

    @if (session('status') == 'verification-link-sent')
        <p class="mb-5 rounded-xl bg-ok-wash px-4 py-3 text-sm font-medium text-ok">Tautan verifikasi baru sudah dikirim.</p>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full sm:w-auto">Kirim ulang email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-semibold text-ink-soft hover:text-ink">Keluar</button>
        </form>
    </div>
</x-guest-layout>
