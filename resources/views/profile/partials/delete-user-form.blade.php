<header>
    <h2 class="text-lg font-bold text-bad">Hapus akun</h2>
    <p class="mt-1 text-sm text-ink-soft">Akun beserta barang dan pesananmu akan dihapus permanen dan tidak bisa dikembalikan.</p>
</header>

<div>
    <button type="button" class="btn-danger-ghost" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">Hapus akun</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold">Yakin ingin menghapus akun?</h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-soft">Semua barang yang kamu jual dan riwayat pesananmu ikut terhapus. Masukkan kata sandi untuk melanjutkan.</p>

            <div class="mt-5">
                <x-input-label for="password" value="Kata sandi" class="sr-only" />
                <x-text-input id="password" name="password" type="password" placeholder="Kata sandi" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" class="btn-ghost" x-on:click="$dispatch('close')">Batal</button>
                <button type="submit" class="btn-danger">Ya, hapus akun</button>
            </div>
        </form>
    </x-modal>
</div>
