<x-layouts.public title="Akses Ditolak (403)">
    <div class="max-w-4xl mx-auto px-4 py-24 sm:py-32 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-rose-50 text-rose-600 mb-8 border border-rose-200/60 shadow-sm">
            <span class="text-3xl font-extrabold">403</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Akses Tidak Diizinkan</h1>
        <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-md mx-auto">
            Anda tidak memiliki izin atau otorisasi yang cukup untuk mengakses halaman ini.
        </p>
        <div class="mt-8 flex items-center justify-center gap-3">
            <x-button href="{{ url('/') }}" variant="primary" size="md">
                Kembali ke Beranda
            </x-button>
            <x-button href="{{ url('/admin') }}" variant="outline" size="md">
                Login Admin
            </x-button>
        </div>
    </div>
</x-layouts.public>
