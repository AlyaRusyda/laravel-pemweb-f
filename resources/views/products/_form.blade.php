{{-- Form bersama untuk tambah dan ubah barang. Variabel: $categories, $product (opsional) --}}
@php
    $editing = isset($product);
    $currentCondition = old('condition', $product->condition ?? 'used');
@endphp

<form action="{{ $editing ? route('products.update', $product) : route('products.store') }}" method="POST" enctype="multipart/form-data"
      x-data="{
          preview: @js($editing ? $product->image_url : null),
          fileName: '',
          drag: false,
          price: @js((string) old('price', $product->price ?? '')),
          desc: @js((string) old('description', $product->description ?? '')),
          busy: false,
          pick(file) {
              if (! file) return;
              this.fileName = file.name;
              this.preview = URL.createObjectURL(file);
          },
          drop(e) {
              this.drag = false;
              const file = e.dataTransfer.files[0];
              if (file && file.type.startsWith('image/')) {
                  this.$refs.file.files = e.dataTransfer.files;
                  this.pick(file);
              }
          },
          rupiah(v) {
              const n = parseInt(v, 10);
              return isNaN(n) ? '' : 'Rp ' + n.toLocaleString('id-ID');
          }
      }"
      @submit="busy = true"
      class="grid gap-8 lg:grid-cols-[.9fr_1.1fr]">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    {{-- Foto --}}
    <div>
        <span class="label">Foto barang</span>
        <label for="image"
               @dragover.prevent="drag = true" @dragleave.prevent="drag = false" @drop.prevent="drop($event)"
               :class="drag ? 'border-denim bg-denim-wash' : 'border-line bg-white hover:border-ink/30'"
               class="relative flex aspect-square cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed text-center transition">
            <template x-if="preview">
                <img :src="preview" alt="Pratinjau foto barang" class="absolute inset-0 h-full w-full object-cover">
            </template>
            <div x-show="!preview" class="px-6">
                <svg class="mx-auto h-10 w-10 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.8"/><path d="m21 16-5-5-9 9"/></svg>
                <p class="mt-3 font-semibold">Tarik foto ke sini atau pilih dari perangkat</p>
                <p class="hint">JPG, PNG, atau WEBP, maksimal 2 MB</p>
            </div>
            <span x-show="preview" x-cloak class="absolute bottom-3 left-3 rounded-full bg-ink/80 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur">Ganti foto</span>
        </label>
        <input x-ref="file" type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event.target.files[0])">
        <p x-show="fileName" x-cloak class="hint truncate" x-text="fileName"></p>
        <x-input-error :messages="$errors->get('image')" />
    </div>

    {{-- Detail --}}
    <div class="space-y-5">
        <div>
            <label for="title" class="label">Nama barang</label>
            <input type="text" name="title" id="title" value="{{ old('title', $product->title ?? '') }}" required maxlength="255"
                   placeholder="Contoh: Buku Algoritma dan Pemrograman" class="field">
            <x-input-error :messages="$errors->get('title')" />
        </div>

        <div>
            <label for="category_id" class="label">Kategori</label>
            <select name="category_id" id="category_id" required class="field">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" />
        </div>

        <div>
            <label for="price" class="label">Harga (Rp)</label>
            <input type="number" name="price" id="price" x-model="price" min="1000" step="500" required inputmode="numeric" placeholder="50000" class="field">
            <p class="hint" x-show="price" x-cloak>Tampil di katalog sebagai <span class="font-bold text-ink" x-text="rupiah(price)"></span></p>
            <x-input-error :messages="$errors->get('price')" />
        </div>

        <fieldset>
            <legend class="label">Kondisi</legend>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="condition" value="{{ $value }}" class="peer sr-only" @checked($currentCondition === $value)>
                        <span class="block rounded-xl border border-line bg-white px-3 py-2.5 text-center text-sm font-semibold text-ink-soft transition hover:border-ink/30 peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-denim peer-focus-visible:ring-offset-2">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('condition')" />
        </fieldset>

        <div>
            <label for="description" class="label">Deskripsi kondisi</label>
            <textarea name="description" id="description" rows="5" required maxlength="2000" x-model="desc"
                      placeholder="Ceritakan kondisi sebenarnya: lama pemakaian, kelengkapan, cacat bila ada." class="field"></textarea>
            <div class="flex justify-between">
                <x-input-error :messages="$errors->get('description')" />
                <p class="hint ml-auto"><span x-text="desc.length">0</span>/2000</p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
            <a href="{{ $editing ? route('products.show', $product) : route('products.my') }}" class="btn-ghost">Batal</a>
            <button type="submit" :disabled="busy" class="btn-primary sm:min-w-40">{{ $editing ? 'Simpan perubahan' : 'Pasang barang' }}</button>
        </div>
    </div>
</form>
