{{-- Tombol pemicu + dialog konfirmasi. Isi slot = label tombol. --}}
@props([
    'action',
    'method' => 'POST',
    'title',
    'message' => null,
    'confirm' => 'Ya, lanjut',
    'tone' => 'primary',
    'fields' => [],
    'textarea' => null, // ['name', 'label', 'placeholder', 'required']
])

<div x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" {{ $attributes->has('class') ? $attributes : $attributes->merge(['class' => 'btn-ghost btn-sm']) }}>{{ $slot }}</button>

    <template x-teleport="body">
        <div x-show="open" x-cloak @keydown.escape.window="open = false"
             class="fixed inset-0 z-[80] flex items-end justify-center p-4 sm:items-center" role="dialog" aria-modal="true">
            <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-ink/50 backdrop-blur-[2px]"></div>

            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                 class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-lift">
                <h3 class="text-lg font-bold text-ink">{{ $title }}</h3>
                @if ($message)
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $message }}</p>
                @endif

                <form method="POST" action="{{ $action }}" class="mt-6"
                      x-data="{ busy: false }" @submit="busy = true">
                    @csrf
                    @if (strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    @foreach ($fields as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach

                    @if ($textarea)
                        <label for="ta-{{ $textarea['name'] }}-{{ md5($action . json_encode($fields)) }}" class="label">{{ $textarea['label'] }}</label>
                        <textarea id="ta-{{ $textarea['name'] }}-{{ md5($action . json_encode($fields)) }}" name="{{ $textarea['name'] }}" rows="3" maxlength="500"
                                  placeholder="{{ $textarea['placeholder'] ?? '' }}" @if (! empty($textarea['required'])) required @endif class="field mb-5"></textarea>
                    @endif

                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button type="button" @click="open = false" class="btn-ghost">Batal</button>
                        <button type="submit" :disabled="busy" class="{{ $tone === 'danger' ? 'btn-danger' : 'btn-primary' }}">{{ $confirm }}</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
