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
    <?php
        $isGoogle = $provider === 'google';
        $labelProvider = $isGoogle ? 'Google' : 'Apple ID';
    ?>

    <div class="mx-auto max-w-lg px-4 sm:px-6 py-12 sm:py-16">
        <div
            x-data="{
                nama: <?php echo \Illuminate\Support\Js::from(old('nama', $isGoogle ? 'Pengguna Google Sembada' : 'Pengguna Apple Sembada'))->toHtml() ?>,
                email: <?php echo \Illuminate\Support\Js::from(old('email', $isGoogle ? 'pengguna.google@gmail.com' : 'pengguna.apple@icloud.com'))->toHtml() ?>,
                privateRelay: false,
                pilihAkun(namaAkun, emailAkun) {
                    this.nama = namaAkun;
                    this.email = emailAkun;
                }
            }"
            class="bg-white rounded-[28px] border border-[#EFEAE2] shadow-[0_14px_45px_rgba(29,21,16,0.08)] overflow-hidden"
        >
            <!-- Provider Header -->
            <div class="px-7 py-6 border-b border-[#EFEAE2] <?php echo e($isGoogle ? 'bg-[#FAF7F2]' : 'bg-[#1F1510] text-white'); ?>">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full <?php echo e($isGoogle ? 'bg-white border border-[#EFEAE2]' : 'bg-white/10 border border-white/15'); ?> flex items-center justify-center shadow-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGoogle): ?>
                                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                </svg>
                            <?php else: ?>
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/>
                                </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] <?php echo e($isGoogle ? 'text-[#786E65]' : 'text-[#D5B588]'); ?>">
                                OAuth Sandbox Lokal
                            </p>
                            <h1 class="text-base font-bold <?php echo e($isGoogle ? 'text-[#1F1A16]' : 'text-white'); ?>">
                                Masuk dengan <?php echo e($labelProvider); ?>

                            </h1>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?php echo e($isGoogle ? 'bg-amber-100 text-amber-800' : 'bg-white/15 text-[#D5B588]'); ?>">
                        Mode Lokal
                    </span>
                </div>
            </div>

            <div class="p-7 space-y-5">
                <p class="text-xs text-[#5E544C] leading-relaxed">
                    Pilih akun <?php echo e($labelProvider); ?> di bawah ini atau isi nama &amp; email untuk melanjutkan masuk ke <strong class="text-[#1F1A16]">Sembada Caffe &amp; Eatery</strong>. Jika email belum terdaftar, akun Member baru (+25 Poin) akan otomatis dibuat.
                </p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($akunContoh->isNotEmpty()): ?>
                    <div class="space-y-2">
                        <p class="text-[11px] font-bold text-[#786E65] uppercase tracking-wider">Pilih Akun Terdaftar</p>
                        <div class="space-y-1.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $akunContoh; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $akun): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    type="button"
                                    @click="pilihAkun(<?php echo \Illuminate\Support\Js::from($akun->nama)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($akun->email)->toHtml() ?>)"
                                    class="w-full text-left px-3.5 py-2.5 rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/70 hover:bg-[#FAF7F2] hover:border-[#8C5A3C] transition flex items-center justify-between gap-3 cursor-pointer"
                                >
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-8 h-8 rounded-full bg-[#78533B] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                            <?php echo e(strtoupper(substr($akun->nama, 0, 1))); ?>

                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-[#1F1A16] truncate"><?php echo e($akun->nama); ?></p>
                                            <p class="text-[11px] text-[#786E65] truncate"><?php echo e($akun->email); ?></p>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-semibold text-[#78533B] shrink-0">Pilih</span>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form method="POST" action="<?php echo e(route('auth.sosial.simulasi', $provider)); ?>" class="space-y-4 pt-2 border-t border-[#EFEAE2]">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="state" value="<?php echo e($state); ?>">

                    <div>
                        <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Nama Lengkap (<?php echo e($labelProvider); ?>)</label>
                        <input
                            type="text"
                            name="nama"
                            x-model="nama"
                            required
                            class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                        >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Email <?php echo e($labelProvider); ?></label>
                        <input
                            type="email"
                            name="email"
                            x-model="email"
                            required
                            class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                        >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isGoogle): ?>
                        <label class="flex items-start gap-2.5 text-xs text-[#5E544C] cursor-pointer bg-[#FAF7F2] p-3 rounded-xl border border-[#EFEAE2]">
                            <input type="checkbox" name="private_relay" value="1" x-model="privateRelay" class="mt-0.5 rounded text-[#78533B] border-[#D6CDC2] focus:ring-[#78533B]">
                            <span>
                                <strong class="text-[#1F1A16]">Sembunyikan Email Saya (Apple Private Relay)</strong><br>
                                <span class="text-[11px] text-[#786E65]">Gunakan alamat relay acak <code>@privaterelay.appleid.com</code> seperti Sign in with Apple asli.</span>
                            </span>
                        </label>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex items-center gap-3 pt-1">
                        <a
                            href="<?php echo e(route('masuk')); ?>"
                            class="w-1/3 text-center rounded-full border border-[#EFEAE2] bg-white hover:bg-[#FAF7F2] text-[#5E544C] py-3 text-xs font-semibold transition"
                        >
                            Batalkan
                        </a>
                        <button
                            type="submit"
                            class="w-2/3 rounded-full <?php echo e($isGoogle ? 'bg-[#78533B] hover:bg-[#5E3E2A]' : 'bg-[#1F1A16] hover:bg-[#332B25]'); ?> text-white py-3 text-xs font-bold tracking-wide transition shadow-md cursor-pointer"
                        >
                            Lanjutkan dengan <?php echo e($labelProvider); ?>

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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/auth/sosial-simulasi.blade.php ENDPATH**/ ?>