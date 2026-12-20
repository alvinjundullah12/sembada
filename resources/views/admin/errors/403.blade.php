<x-layouts.admin title="Akses Dibatasi (403) · Sembada ERP">
    <div class="bg-white rounded-xl border border-zinc-200/90 p-8 sm:p-10 text-center max-w-lg mx-auto my-12 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
        <span class="inline-block px-2.5 py-1 rounded-md bg-rose-50 border border-rose-200 text-rose-700 font-mono font-semibold text-xs mb-3">
            HTTP 403
        </span>
        <h1 class="text-xl font-semibold text-zinc-900 mb-2">Akses Modul Dibatasi</h1>
        <p class="text-sm text-zinc-600 mb-6 leading-relaxed">
            {{ $pesan ?? 'Halaman ini hanya dapat diakses oleh pengguna dengan peran Administrator.' }}
        </p>
        <a href="{{ route('admin.pesanan') }}" class="inline-flex items-center rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white px-4 py-2 text-sm font-medium transition">
            Kembali ke Antrean Pesanan Kasir
        </a>
    </div>
</x-layouts.admin>
