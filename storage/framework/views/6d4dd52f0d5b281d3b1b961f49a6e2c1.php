<?php
    $jumlahSemua = $daftarAlamat->count();
    $jumlahRumah = $daftarAlamat->filter(fn ($a) => str_contains(strtolower($a->label), 'rumah'))->count();
    $jumlahKantor = $daftarAlamat->filter(fn ($a) => str_contains(strtolower($a->label), 'kantor') || str_contains(strtolower($a->label), 'studio') || str_contains(strtolower($a->label), 'kerja'))->count();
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
            cari: '',
            tab: 'semua',
            modalTerbuka: <?php echo e($errors->any() ? 'true' : 'false'); ?>,
            modeEdit: false,
            actionUrl: '<?php echo e(route('akun.alamat.simpan')); ?>',
            form: {
                label: 'Rumah',
                nama_penerima: '<?php echo e(addslashes(auth()->user()->nama)); ?>',
                telepon_penerima: '<?php echo e(addslashes((string) auth()->user()->telepon)); ?>',
                alamat_lengkap: '',
                kecamatan: '',
                kota: 'Yogyakarta',
                kode_pos: '',
                patokan: '',
                estimasi_jarak_km: 3.0,
                utama: false
            },
            bukaTambah() {
                this.modeEdit = false;
                this.actionUrl = '<?php echo e(route('akun.alamat.simpan')); ?>';
                this.form = {
                    label: 'Rumah',
                    nama_penerima: '<?php echo e(addslashes(auth()->user()->nama)); ?>',
                    telepon_penerima: '<?php echo e(addslashes((string) auth()->user()->telepon)); ?>',
                    alamat_lengkap: '',
                    kecamatan: '',
                    kota: 'Yogyakarta',
                    kode_pos: '',
                    patokan: '',
                    estimasi_jarak_km: 3.0,
                    utama: <?php echo e($daftarAlamat->isEmpty() ? 'true' : 'false'); ?>

                };
                this.modalTerbuka = true;
            },
            bukaEdit(data, updateUrl) {
                this.modeEdit = true;
                this.actionUrl = updateUrl;
                this.form = {
                    label: data.label,
                    nama_penerima: data.nama_penerima,
                    telepon_penerima: data.telepon_penerima,
                    alamat_lengkap: data.alamat_lengkap,
                    kecamatan: data.kecamatan || '',
                    kota: data.kota || 'Yogyakarta',
                    kode_pos: data.kode_pos || '',
                    patokan: data.patokan || '',
                    estimasi_jarak_km: data.estimasi_jarak_km || 3.0,
                    utama: Boolean(data.utama)
                };
                this.modalTerbuka = true;
            },
            cocokFilter(label, teksGabungan) {
                const q = this.cari.trim().toLowerCase();
                if (q && !teksGabungan.toLowerCase().includes(q)) return false;
                const l = label.toLowerCase();
                if (this.tab === 'rumah') return l.includes('rumah');
                if (this.tab === 'kantor') return l.includes('kantor') || l.includes('studio') || l.includes('kerja');
                return true;
            }
        }"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
    >
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-6">
            <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="<?php echo e(route('akun.profil')); ?>" class="hover:text-[#1F1A16] transition">Akun Saya</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Alamat Pengiriman</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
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

            <div class="lg:col-span-8 space-y-6">
                <!-- Header Section (Matches Alamat Pengiriman PDF) -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#1F1A16]">Alamat Pengiriman Biji Kopi &amp; Kado</h1>
                        <p class="text-xs text-[#786E65] mt-1">Kelola alamat tujuan untuk pengiriman biji kopi sangrai fresh roast, hampers, dan pesanan delivery kedai.</p>
                    </div>
                    <button
                        type="button"
                        @click="bukaTambah()"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#221812] hover:bg-[#8C5A3C] text-white px-5 py-2.5 text-xs font-bold transition shadow-sm shrink-0"
                    >
                        <span>+</span>
                        <span>Tambah Alamat Baru</span>
                    </button>
                </div>

                <!-- Search & Tabs Bar -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-4 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-[#9E9389] absolute left-3.5 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input
                            type="text"
                            x-model="cari"
                            placeholder="Cari nama penerima, jalan, atau label lokasi..."
                            class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2] focus:bg-white pl-10 pr-4 py-2 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                        >
                    </div>
                    <div class="flex items-center gap-1.5 text-xs font-semibold shrink-0 overflow-x-auto">
                        <button type="button" @click="tab = 'semua'" :class="tab === 'semua' ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#786E65] hover:text-[#1F1A16]'" class="px-3.5 py-2 rounded-xl transition whitespace-nowrap">
                            Semua Alamat (<?php echo e($jumlahSemua); ?>)
                        </button>
                        <button type="button" @click="tab = 'rumah'" :class="tab === 'rumah' ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#786E65] hover:text-[#1F1A16]'" class="px-3.5 py-2 rounded-xl transition whitespace-nowrap">
                            Rumah (<?php echo e($jumlahRumah); ?>)
                        </button>
                        <button type="button" @click="tab = 'kantor'" :class="tab === 'kantor' ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#786E65] hover:text-[#1F1A16]'" class="px-3.5 py-2 rounded-xl transition whitespace-nowrap">
                            Kantor (<?php echo e($jumlahKantor); ?>)
                        </button>
                    </div>
                </div>

                <!-- Address Cards Grid -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarAlamat->isEmpty()): ?>
                    <div class="bg-white rounded-2xl border border-[#EFEAE2] p-10 text-center space-y-3">
                        <h3 class="text-sm font-bold text-[#1F1A16]">Belum Ada Alamat Tersimpan</h3>
                        <p class="text-xs text-[#786E65] max-w-md mx-auto">Simpan alamat rumah atau kantor Anda untuk mempercepat checkout pengiriman beans dan minuman hangat Sembada.</p>
                        <button type="button" @click="bukaTambah()" class="inline-flex items-center gap-1.5 rounded-full bg-[#8C5A3C] text-white px-5 py-2.5 text-xs font-bold hover:bg-[#734327] transition">
                            + Tambah Alamat Pertama
                        </button>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarAlamat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $al): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $searchString = "{$al->label} {$al->nama_penerima} {$al->alamat_lengkap} {$al->kecamatan} {$al->kota}";
                                $alamatJson = [
                                    'label' => $al->label,
                                    'nama_penerima' => $al->nama_penerima,
                                    'telepon_penerima' => $al->telepon_penerima,
                                    'alamat_lengkap' => $al->alamat_lengkap,
                                    'kecamatan' => $al->kecamatan,
                                    'kota' => $al->kota,
                                    'kode_pos' => $al->kode_pos,
                                    'patokan' => $al->patokan,
                                    'estimasi_jarak_km' => $al->estimasi_jarak_km,
                                    'utama' => $al->utama,
                                ];
                            ?>
                            <div
                                x-show="cocokFilter('<?php echo e(addslashes($al->label)); ?>', '<?php echo e(addslashes($searchString)); ?>')"
                                class="bg-white rounded-2xl <?php echo e($al->utama ? 'border-2 border-[#8C5A3C] shadow-[0_6px_24px_rgba(140,90,60,0.08)]' : 'border border-[#EFEAE2]'); ?> p-5 flex flex-col justify-between space-y-4 transition hover:border-[#8C5A3C]/60"
                            >
                                <div class="space-y-3">
                                    <!-- Top Label & Badges -->
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-1 rounded-lg bg-[#FAF7F2] border border-[#EFEAE2] text-[10px] font-bold uppercase tracking-wider text-[#8C5A3C]">
                                                <?php echo e($al->label); ?>

                                            </span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($al->utama): ?>
                                                <span class="px-2.5 py-1 rounded-lg bg-[#221812] text-white text-[10px] font-bold uppercase tracking-wider">
                                                    Utama
                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                        <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 px-2.5 py-0.5 rounded-full">
                                            <?php echo e(number_format((float) $al->estimasi_jarak_km, 1)); ?> km
                                        </span>
                                    </div>

                                    <!-- Recipient & Full Address -->
                                    <div>
                                        <h3 class="font-bold text-sm text-[#1F1A16]">
                                            <?php echo e($al->nama_penerima); ?>

                                            <span class="text-[#786E65] font-medium text-xs">&bull; <span class="font-mono"><?php echo e($al->telepon_penerima); ?></span></span>
                                        </h3>
                                        <p class="text-xs text-[#5E544C] leading-relaxed mt-1.5">
                                            <?php echo e($al->alamat_lengkap); ?><br>
                                            <?php echo e($al->kecamatan ? $al->kecamatan . ', ' : ''); ?><?php echo e($al->kota); ?> <?php echo e($al->kode_pos); ?>

                                        </p>
                                    </div>

                                    <!-- Delivery Notes Callout -->
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($al->patokan): ?>
                                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] px-3 py-2 text-[11px] text-[#5E544C]">
                                            <span class="font-semibold text-[#1F1A16]">Catatan / Patokan:</span> "<?php echo e($al->patokan); ?>"
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <p class="text-[10.5px] font-semibold text-[#786E65]">
                                        Pinpoint Area Pengiriman Terverifikasi
                                    </p>
                                </div>

                                <!-- Action Links (Matches PDF) -->
                                <div class="pt-3 border-t border-[#F5F2EB] flex items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-3">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$al->utama): ?>
                                            <form method="POST" action="<?php echo e(route('akun.alamat.utama', $al)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <button type="submit" class="font-bold text-[#8C5A3C] hover:text-[#221812] transition">
                                                    Jadikan Alamat Utama
                                                </button>
                                            </form>
                                            <span class="text-[#DCD5CC]">|</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <button
                                            type="button"
                                            @click="bukaEdit(<?php echo e(Illuminate\Support\Js::from($alamatJson)); ?>, '<?php echo e(route('akun.alamat.perbarui', $al)); ?>')"
                                            class="font-bold text-[#1F1A16] hover:text-[#8C5A3C] transition"
                                        >
                                            Ubah Alamat
                                        </button>
                                    </div>

                                    <form method="POST" action="<?php echo e(route('akun.alamat.hapus', $al)); ?>" onsubmit="return confirm('Hapus alamat <?php echo e(addslashes($al->label)); ?>?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="font-semibold text-rose-600 hover:text-rose-800 transition">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Paxel Freshness Protected Info Banner (Matches PDF) -->
                <div class="rounded-2xl bg-[#221812] text-[#FAF7F2] p-6 shadow-sm space-y-1.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-white">Pengiriman Berpendingin Sameday</h4>
                        <span class="px-2 py-0.5 rounded-full bg-[#8C5A3C] text-[10px] font-bold text-white">Freshness Protected</span>
                    </div>
                    <p class="text-[11px] text-[#D8CFC6] leading-relaxed">
                        Setiap pengiriman biji kopi single origin, signature blend, dan cold brew Sembada dilengkapi kemasan kedap aroma &amp; pendingin terkontrol untuk mencegah dehidrasi biji, menjaga kestabilan degassing karbon dioksida, serta mengunci profil aroma floral dan fruity hingga di cangkir Anda.
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal Tambah / Ubah Alamat -->
        <div
            x-show="modalTerbuka"
            style="display:none;"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm"
            x-transition.opacity
        >
            <div @click.away="modalTerbuka = false" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-xl w-full p-6 sm:p-8 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]" x-text="modeEdit ? 'Ubah Alamat Pengiriman' : 'Tambah Alamat Pengiriman Baru'"></h2>
                        <p class="text-[11px] text-[#786E65]">Pastikan detail alamat dan estimasi jarak akurat untuk perhitungan ongkir.</p>
                    </div>
                    <button type="button" @click="modalTerbuka = false" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center text-[#1F1A16] font-bold">
                        &times;
                    </button>
                </div>

                <form method="POST" :action="actionUrl" class="space-y-4 text-xs">
                    <?php echo csrf_field(); ?>
                    <template x-if="modeEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Label Lokasi</label>
                            <input type="text" name="label" x-model="form.label" required placeholder="Rumah / Kantor / Studio" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Estimasi Jarak dari Kedai (km)</label>
                            <input type="number" step="0.1" min="0.5" max="25" name="estimasi_jarak_km" x-model="form.estimasi_jarak_km" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Nama Penerima</label>
                            <input type="text" name="nama_penerima" x-model="form.nama_penerima" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="telepon_penerima" x-model="form.telepon_penerima" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Detail Lokasi (Jalan, Nomor, RT/RW, Gedung)</label>
                        <textarea name="alamat_lengkap" x-model="form.alamat_lengkap" rows="2" required placeholder="Jl. ... No. ..." class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Kecamatan</label>
                        <input type="text" name="kecamatan" x-model="form.kecamatan" required placeholder="Contoh: Depok / Ngaglik" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                        <input type="hidden" name="kota" x-model="form.kota">
                        <input type="hidden" name="kode_pos" x-model="form.kode_pos">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Patokan / Catatan Kurir <span class="font-normal text-[#9E9389]">(Opsional)</span></label>
                        <input type="text" name="patokan" x-model="form.patokan" placeholder="Contoh: Pagar hitam, titipkan ke satpam jika keluar" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <label class="flex items-center gap-2 text-[#1F1A16] font-semibold cursor-pointer pt-1">
                        <input type="checkbox" name="utama" value="1" x-model="form.utama" class="rounded text-[#8C5A3C] border-[#D6CDC2] focus:ring-[#8C5A3C]">
                        <span>Jadikan sebagai alamat pengiriman utama</span>
                    </label>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#F5F2EB]">
                        <button type="button" @click="modalTerbuka = false" class="px-4 py-2.5 rounded-full text-xs font-semibold text-[#786E65] hover:bg-[#FAF7F2]">Batal</button>
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#221812] hover:bg-[#8C5A3C] text-white text-xs font-bold transition shadow-sm" x-text="modeEdit ? 'Simpan Perubahan' : 'Simpan Alamat'"></button>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/akun/alamat.blade.php ENDPATH**/ ?>