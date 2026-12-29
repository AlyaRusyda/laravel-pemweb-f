<x-app-layout title="Profil">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold sm:text-4xl">Profil</h1>
        <p class="mb-8 mt-1 text-sm text-ink-soft">Kelola data akun yang dilihat pembeli dan penjual.</p>

        <div class="divide-y divide-line rounded-2xl border border-line bg-white">
            <section class="grid gap-6 p-5 sm:p-8 md:grid-cols-[.8fr_1.2fr]">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="grid gap-6 p-5 sm:p-8 md:grid-cols-[.8fr_1.2fr]">
                @include('profile.partials.update-password-form')
            </section>

            <section class="grid gap-6 p-5 sm:p-8 md:grid-cols-[.8fr_1.2fr]">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>
