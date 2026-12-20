<div wire:poll.5s="cekStatus" class="rounded-2xl bg-[#FFFBF5] border border-[#E6DCD0] px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
    <div class="flex items-center gap-2.5 text-[#5A4B40]">
        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
        <span>Halaman memantau status pembayaran otomatis setiap 5 detik.</span>
    </div>
    <button
        type="button"
        wire:click="cekStatus"
        wire:loading.attr="disabled"
        class="px-3.5 py-1.5 rounded-lg bg-white hover:bg-[#EFE7DB] border border-[#DFD5C8] text-[11px] font-bold text-[#78533B] transition cursor-pointer shrink-0"
    >
        <span wire:loading.remove wire:target="cekStatus">Periksa Sekarang</span>
        <span wire:loading wire:target="cekStatus">Memeriksa...</span>
    </button>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/pelanggan/pemantau-pembayaran-livewire.blade.php ENDPATH**/ ?>