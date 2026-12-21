<x-app-layout title="Kelola kategori">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold sm:text-4xl">Kelola kategori</h1>
        <p class="mb-8 mt-1 text-sm text-ink-soft">Kategori dipakai penjual untuk mengelompokkan barang dan pembeli untuk menyaring katalog.</p>

        {{-- Tambah --}}
        <form action="{{ route('categories.store') }}" method="POST" x-data="{ busy: false }" @submit="busy = true"
              class="mb-8 grid gap-3 rounded-2xl border border-line bg-white p-5 sm:grid-cols-[1fr_1.4fr_auto] sm:items-start">
            @csrf
            <div>
                <label for="new-name" class="label">Nama kategori</label>
                <input id="new-name" type="text" name="name" value="{{ old('name') }}" maxlength="100" required placeholder="Contoh: Alat musik" class="field">
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div>
                <label for="new-desc" class="label">Deskripsi <span class="font-normal text-ink-soft">(opsional)</span></label>
                <input id="new-desc" type="text" name="description" value="{{ old('description') }}" maxlength="255" placeholder="Barang apa saja yang masuk" class="field">
                <x-input-error :messages="$errors->get('description')" />
            </div>
            <button type="submit" :disabled="busy" class="btn-primary sm:mt-[1.65rem]">Tambah</button>
        </form>

        {{-- Daftar --}}
        @if ($categories->isNotEmpty())
            <ul class="divide-y divide-line overflow-hidden rounded-2xl border border-line bg-white">
                @foreach ($categories as $category)
                    @php
                        $editedHere = (string) old('_category') === (string) $category->id && $errors->category_update->any();
                    @endphp
                    <li x-data="{ edit: {{ $editedHere ? 'true' : 'false' }} }" class="p-4 sm:p-5">
                        <div x-show="!edit" class="flex flex-wrap items-center gap-3">
                            <div class="min-w-0 flex-1 basis-56">
                                <p class="font-bold">{{ $category->name }}</p>
                                <p class="text-sm text-ink-soft">{{ $category->description ?: 'Belum ada deskripsi' }}</p>
                            </div>
                            <span class="rounded-full bg-paper px-3 py-1 text-xs font-semibold text-ink-soft">{{ $category->products_count }} barang</span>
                            <div class="flex gap-2">
                                <button type="button" @click="edit = true; $nextTick(() => $refs.name.focus())" class="btn-ghost btn-sm">Ubah</button>
                                @if ($category->products_count === 0)
                                    <x-confirm-form :action="route('categories.destroy', $category)" method="DELETE" tone="danger"
                                        title="Hapus kategori “{{ $category->name }}”?"
                                        message="Kategori ini kosong, jadi aman dihapus."
                                        confirm="Ya, hapus" class="btn-danger-ghost btn-sm">Hapus</x-confirm-form>
                                @else
                                    <span class="btn-ghost btn-sm cursor-not-allowed opacity-40" title="Masih berisi barang">Hapus</span>
                                @endif
                            </div>
                        </div>

                        <form x-show="edit" x-cloak x-transition action="{{ route('categories.update', $category) }}" method="POST" class="grid gap-3 sm:grid-cols-[1fr_1.4fr_auto] sm:items-end">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="_category" value="{{ $category->id }}">
                            <div>
                                <label for="name-{{ $category->id }}" class="label">Nama</label>
                                <input x-ref="name" id="name-{{ $category->id }}" type="text" name="name" value="{{ $editedHere ? old('name') : $category->name }}" maxlength="100" required class="field">
                                @if ($editedHere)
                                    <x-input-error :messages="$errors->category_update->get('name')" />
                                @endif
                            </div>
                            <div>
                                <label for="desc-{{ $category->id }}" class="label">Deskripsi</label>
                                <input id="desc-{{ $category->id }}" type="text" name="description" value="{{ $editedHere ? old('description') : $category->description }}" maxlength="255" class="field">
                                @if ($editedHere)
                                    <x-input-error :messages="$errors->category_update->get('description')" />
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="btn-primary">Simpan</button>
                                <button type="button" @click="edit = false" class="btn-ghost">Batal</button>
                            </div>
                        </form>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">{{ $categories->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-line bg-white px-6 py-14 text-center text-sm text-ink-soft">Belum ada kategori. Tambahkan yang pertama di atas.</div>
        @endif
    </div>
</x-app-layout>
