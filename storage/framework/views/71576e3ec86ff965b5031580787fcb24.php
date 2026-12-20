<?php
    $member = $user->member;
    $pref = is_array($member?->preferensi_notifikasi) ? $member->preferensi_notifikasi : [];
    $panggilanAktif = old('panggilan', $pref['nama_panggilan'] ?? explode(' ', $user->nama)[0]);
    $tglLahir = $member?->tanggal_lahir;
    $tglDipilih = (int) old('tgl_lahir', $tglLahir?->day ?? 20);
    $blnDipilih = (int) old('bln_lahir', $tglLahir?->month ?? 4);
    $thnDipilih = (int) old('thn_lahir', $tglLahir?->year ?? 1994);

    $metodeSeduhAktif = old('metode_seduh', $pref['metode_seduh'] ?? ['Manual Brew V60']);
    $karakterRasaAktif = old('karakter_rasa', $pref['karakter_rasa'] ?? ['Fruity & Citrus Berries']);
    $susuAktif = old('preferensi_susu', $pref['preferensi_susu'] ?? 'oat');

    $daftarMetodeSeduh = ['Manual Brew V60', 'Espresso Base', 'Japanese Cold Brew', 'Aeropress', 'Syphon'];
    $daftarKarakterRasa = [
        'Floral & Jasmine',
        'Fruity & Citrus Berries',
        'Chocolaty & Molasses',
        'Nutty & Brown Sugar',
        'Spices & Herbal Warmth',
    ];
?>

<?php if (isset($component)) { $__componentOriginaldc4d54683c6887a944d55922532dde73 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc4d54683c6887a944d55922532dde73 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pelanggan','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pelanggan'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div
        x-data="{
            bukaPreferensi: false,
            seduh: <?php echo e(Illuminate\Support\Js::from(array_values((array) $metodeSeduhAktif))); ?>,
            rasa: <?php echo e(Illuminate\Support\Js::from(array_values((array) $karakterRasaAktif))); ?>,
            susu: '<?php echo e($susuAktif); ?>',
            toggleSeduh(item) {
                if (this.seduh.includes(item)) {
                    this.seduh = this.seduh.filter(i => i !== item);
                } else {
                    if (this.seduh.length >= 2) this.seduh.shift();
                    this.seduh.push(item);
                }
            },
            toggleRasa(item) {
                if (this.rasa.includes(item)) {
                    this.rasa = this.rasa.filter(i => i !== item);
                } else {
                    this.rasa.push(item);
                }
            }
        }"
        class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-3">
                <?php if (isset($component)) { $__componentOriginala898a2a4205a77e80d1fc6cc85ee5338 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-akun','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-akun'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338)): ?>
<?php $attributes = $__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338; ?>
<?php unset($__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala898a2a4205a77e80d1fc6cc85ee5338)): ?>
<?php $component = $__componentOriginala898a2a4205a77e80d1fc6cc85ee5338; ?>
<?php unset($__componentOriginala898a2a4205a77e80d1fc6cc85ee5338); ?>
<?php endif; ?>
            </div>

            <div class="lg:col-span-9">
                <form method="POST" action="<?php echo e(route('akun.profil.perbarui')); ?>" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_2px_12px_rgba(29,21,16,0.03)] space-y-6">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="border-b border-[#F5F2EB] pb-4">
                        <h1 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16]">Profil Saya</h1>
                        <p class="text-xs text-[#786E65] mt-1">Kelola informasi pribadi dan detail kontak akun Anda.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                value="<?php echo e(old('nama', $user->nama)); ?>"
                                required
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-[11px] text-rose-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Nama Panggilan</label>
                            <input
                                type="text"
                                name="panggilan"
                                value="<?php echo e($panggilanAktif); ?>"
                                placeholder="Contoh: Rian"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <input
                                    type="email"
                                    value="<?php echo e($user->email); ?>"
                                    disabled
                                    class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2] pl-3.5 pr-24 py-2.5 text-xs text-[#6B6158] cursor-not-allowed"
                                >
                                <span class="inset-y-0 right-3 flex items-center text-[10px] text-emerald-700 font-semibold absolute pointer-events-none">
                                    Terverifikasi
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Nomor WhatsApp</label>
                            <input
                                type="text"
                                name="telepon"
                                value="<?php echo e(old('telepon', $user->telepon)); ?>"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-[11px] text-rose-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-[#1F1A16]">Tanggal Lahir</label>
                            <span class="text-[11px] text-[#9E9389]">Opsional &bull; untuk promo ulang tahun</span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-xs">
                            <select name="tgl_lahir" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($d = 1; $d <= 31; $d++): ?>
                                    <option value="<?php echo e($d); ?>" <?php if($tglDipilih === $d): echo 'selected'; endif; ?>><?php echo e($d); ?></option>
                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <select name="bln_lahir" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($idx + 1); ?>" <?php if($blnDipilih === $idx + 1): echo 'selected'; endif; ?>><?php echo e($m); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <select name="thn_lahir" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($y = 2010; $y >= 1960; $y--): ?>
                                    <option value="<?php echo e($y); ?>" <?php if($thnDipilih === $y): echo 'selected'; endif; ?>><?php echo e($y); ?></option>
                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Hidden Inputs untuk Preferensi Kopi -->
                    <template x-for="item in seduh" :key="'s-'+item">
                        <input type="hidden" name="metode_seduh[]" :value="item">
                    </template>
                    <template x-for="item in rasa" :key="'r-'+item">
                        <input type="hidden" name="karakter_rasa[]" :value="item">
                    </template>
                    <input type="hidden" name="preferensi_susu" :value="susu">

                    <!-- Preferensi Kopi (Collapsible agar tampilan utama tetap bersih) -->
                    <div class="pt-4 border-t border-[#F5F2EB]">
                        <button
                            type="button"
                            @click="bukaPreferensi = !bukaPreferensi"
                            class="w-full flex items-center justify-between text-left py-1 group cursor-pointer"
                        >
                            <div>
                                <span class="text-xs font-semibold text-[#1F1A16] group-hover:text-[#78533B] transition">Preferensi Kopi &amp; Seduhan</span>
                                <p class="text-[11px] text-[#786E65]">Opsional &bull; <?php echo e(implode(', ', (array) $metodeSeduhAktif) ?: 'Belum diatur'); ?></p>
                            </div>
                            <svg class="w-4 h-4 text-[#786E65] transition-transform duration-200" :class="bukaPreferensi ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="bukaPreferensi" x-transition style="display:none;" class="pt-4 space-y-4">
                            <div class="space-y-2">
                                <label class="block text-[11px] font-semibold text-[#1F1A16]">Metode Seduh Favorit <span class="font-normal text-[#786E65]">(Maks. 2)</span></label>
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarMetodeSeduh; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button
                                            type="button"
                                            @click="toggleSeduh('<?php echo e($m); ?>')"
                                            :class="seduh.includes('<?php echo e($m); ?>') ? 'bg-[#221812] text-white border-[#221812]' : 'border-[#E6DDD0] bg-[#FAF7F2] text-[#4A423B] hover:border-[#8C5A3C]'"
                                            class="px-3 py-1.5 rounded-full border text-[11px] font-medium transition cursor-pointer"
                                        >
                                            <?php echo e($m); ?>

                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-[11px] font-semibold text-[#1F1A16]">Karakter Rasa</label>
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarKarakterRasa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button
                                            type="button"
                                            @click="toggleRasa('<?php echo e($r); ?>')"
                                            :class="rasa.includes('<?php echo e($r); ?>') ? 'bg-[#F8EAE0] text-[#9A4B16] border-[#D98245]' : 'bg-[#FAF7F2] text-[#5E544C] border-[#EFEAE2] hover:border-[#8C5A3C]'"
                                            class="px-3 py-1.5 rounded-full border text-[11px] font-medium transition cursor-pointer"
                                        >
                                            <?php echo e($r); ?>

                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-[11px] font-semibold text-[#1F1A16]">Pilihan Susu</label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                                        ['val' => 'oat', 'nama' => 'Oat Milk'],
                                        ['val' => 'almond', 'nama' => 'Almond Milk'],
                                        ['val' => 'fresh_milk', 'nama' => 'Fresh Dairy Milk'],
                                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optSusu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button
                                            type="button"
                                            @click="susu = '<?php echo e($optSusu['val']); ?>'"
                                            :class="susu === '<?php echo e($optSusu['val']); ?>' ? 'border-[#78533B] bg-[#FAF6F0] text-[#1F1A16] font-semibold' : 'border-[#EFEAE2] bg-white text-[#5E544C] hover:border-[#8C5A3C]/60'"
                                            class="px-3.5 py-2.5 rounded-xl border text-left text-xs transition cursor-pointer"
                                        >
                                            <?php echo e($optSusu['nama']); ?>

                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#F5F2EB]">
                        <button type="reset" class="px-4 py-2 rounded-full border border-[#E5DDD2] bg-white text-xs font-medium text-[#5E544C] hover:bg-[#FAF7F2] transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-full bg-[#221812] hover:bg-[#78533B] text-white text-xs font-semibold transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc4d54683c6887a944d55922532dde73)): ?>
<?php $attributes = $__attributesOriginaldc4d54683c6887a944d55922532dde73; ?>
<?php unset($__attributesOriginaldc4d54683c6887a944d55922532dde73); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc4d54683c6887a944d55922532dde73)): ?>
<?php $component = $__componentOriginaldc4d54683c6887a944d55922532dde73; ?>
<?php unset($__componentOriginaldc4d54683c6887a944d55922532dde73); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/akun/profil.blade.php ENDPATH**/ ?>