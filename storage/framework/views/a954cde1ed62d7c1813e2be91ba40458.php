<form wire:submit="simpan" class="bg-white rounded-xl border border-zinc-200/90 p-6 space-y-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
    <div class="border-b border-zinc-100 pb-3">
        <h3 class="text-base font-semibold text-zinc-900"><?php echo e($produkId ? 'Perbarui Data Sajian' : 'Tambah Racikan Menu Baru'); ?></h3>
        <p class="text-xs text-zinc-500 mt-0.5">Lengkapi data katalog, harga jual, dan informasi origin menu.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Kategori Menu</label>
            <select wire:model="kategori_id" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none transition">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kat->id); ?>"><?php echo e($kat->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Kode SKU Produk</label>
            <input type="text" wire:model="sku" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-mono font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none transition" placeholder="Contoh: SMB-BV-09">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['sku'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-rose-600 mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nama Sajian</label>
            <input type="text" wire:model="nama" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none transition" placeholder="Contoh: Kopi Susu Aren Sembada">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-rose-600 mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Harga Jual (Rp)</label>
            <input type="number" wire:model="harga_dasar" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">HPP / COGS Awal (Rp)</label>
            <input type="number" wire:model="hpp" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Origin Biji / Bahan</label>
            <input type="text" wire:model="origin" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none transition" placeholder="Contoh: Gayo Aceh">
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Tasting Notes (Koma)</label>
            <input type="text" wire:model="catatan_rasa_teks" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none transition" placeholder="Karamel, Cokelat, Cengkeh">
        </div>
    </div>

    <div>
        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Deskripsi Sensori &amp; Karakteristik</label>
        <textarea wire:model="deskripsi" rows="2" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none transition" placeholder="Jelaskan aroma, body, rasa, dan racikan..."></textarea>
    </div>

    <div>
        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Foto Sajian / Gambar Menu</label>
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-xl border border-dashed border-zinc-300 bg-zinc-50/70 p-4">
            <div class="w-20 h-20 rounded-xl border border-zinc-200 bg-white overflow-hidden shrink-0 flex items-center justify-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($gambar): ?>
                    <img src="<?php echo e($gambar->temporaryUrl()); ?>" alt="Preview gambar menu" class="w-full h-full object-cover">
                <?php elseif($gambarLama): ?>
                    <img src="<?php echo e($gambarLama); ?>" alt="Gambar menu saat ini" class="w-full h-full object-cover">
                <?php else: ?>
                    <svg class="w-7 h-7 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="flex-1 min-w-0 space-y-1.5">
                <input
                    type="file"
                    wire:model="gambar"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-xs text-zinc-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#78533B]/10 file:text-[#78533B] hover:file:bg-[#78533B]/20 cursor-pointer"
                >
                <p class="text-[11px] text-zinc-500">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                <div wire:loading wire:target="gambar" class="text-[11px] font-medium text-[#78533B]">
                    Mengunggah pratinjau gambar...
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['gambar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-xs text-rose-600 block"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-6 pt-1 text-[13px]">
        <label class="inline-flex items-center gap-2 text-zinc-800 cursor-pointer">
            <input type="checkbox" wire:model="tersedia" class="rounded border-zinc-300 text-[#78533B] focus:ring-[#78533B]">
            <span class="font-medium">Tersedia Dijual</span>
        </label>
        <label class="inline-flex items-center gap-2 text-zinc-800 cursor-pointer">
            <input type="checkbox" wire:model="unggulan" class="rounded border-zinc-300 text-[#78533B] focus:ring-[#78533B]">
            <span class="font-medium">Sorot di Carousel Hero</span>
        </label>
        <label class="inline-flex items-center gap-2 text-zinc-800 cursor-pointer">
            <input type="checkbox" wire:model="bisa_gilingan" class="rounded border-zinc-300 text-[#78533B] focus:ring-[#78533B]">
            <span class="font-medium">Opsi Gilingan Kopi</span>
        </label>
        <label class="inline-flex items-center gap-2 text-zinc-800 cursor-pointer">
            <input type="checkbox" wire:model="bisa_kustom_minuman" class="rounded border-zinc-300 text-[#78533B] focus:ring-[#78533B]">
            <span class="font-medium">Kustom Racikan (Susu/Es/Gula)</span>
        </label>
    </div>

    <div class="flex justify-end pt-4 border-t border-zinc-100">
        <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white px-5 py-2 text-sm font-semibold transition shadow-sm">
            <?php echo e($produkId ? 'Simpan Pembaruan Menu' : '+ Publikasikan Menu Baru'); ?>

        </button>
    </div>
</form>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/admin/form-produk.blade.php ENDPATH**/ ?>