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
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="bg-white rounded-[28px] border border-[#EFEAE2] shadow-[0_14px_45px_rgba(29,21,16,0.07)] overflow-hidden grid grid-cols-1 md:grid-cols-12 items-stretch">
            <!-- Left Editorial Panel -->
            <div class="md:col-span-5 bg-[#1F1510] text-[#FAF7F2] p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                <img src="<?php echo e(asset('assets/images/matcha.jpg')); ?>" alt="Sembada Member Club" class="absolute inset-0 w-full h-full object-cover opacity-20">
                <div class="absolute inset-0 bg-gradient-to-t from-[#16100C] via-[#1F1510]/85 to-[#1F1510]/75"></div>

                <div class="relative z-10 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-[#D5B588] text-[10px] font-bold uppercase tracking-[0.18em] border border-white/15">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D5B588]"></span>
                        Klub Kopi &amp; Eatery Nusantara
                    </span>

                    <div class="space-y-3">
                        <p class="font-serif italic text-sm text-[#D5B588]">Keanggotaan Eksklusif</p>
                        <h1 class="font-serif text-2xl sm:text-3xl font-bold leading-snug text-white">
                            Mulai Perjalanan Seduhan Nusantara Anda.
                        </h1>
                    </div>

                    <p class="text-xs sm:text-sm text-[#D8CFC6] leading-relaxed font-light">
                        Bergabung sekarang dan langsung terima 25 Sembada Beans Points selamat datang, prioritas reservasi meja, dan voucher promo member.
                    </p>
                </div>

                <div class="relative z-10 pt-8 mt-8 border-t border-white/10 flex items-center justify-between text-xs">
                    <span class="text-[11px] text-[#D8CFC6]">Gratis Seumur Hidup</span>
                    <span class="text-[11px] font-bold text-[#D5B588]">+25 Bonus Poin</span>
                </div>
            </div>

            <!-- Right Registration Form -->
            <div x-data="{ tampilSandi: false }" class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center space-y-5 bg-white">
                <div class="grid grid-cols-2 border-b border-[#EFEAE2] text-sm font-bold text-center">
                    <a href="<?php echo e(route('masuk')); ?>" class="text-[#9E9389] hover:text-[#1F1A16] transition pb-3">
                        Masuk (Login)
                    </a>
                    <span class="text-[#1F1A16] border-b-2 border-[#78533B] pb-3 cursor-default">
                        Daftar
                    </span>
                </div>

                <form method="POST" action="<?php echo e(route('daftar.proses')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            value="<?php echo e(old('nama')); ?>"
                            required
                            placeholder="Contoh: Rian Pratama"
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="<?php echo e(old('email')); ?>"
                                required
                                placeholder="rian@email.com"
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

                        <div>
                            <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Nomor WhatsApp</label>
                            <input
                                type="tel"
                                name="telepon"
                                value="<?php echo e(old('telepon')); ?>"
                                required
                                placeholder="081234567890"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['telepon'];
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
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Tanggal Lahir <span class="font-normal text-[#9E9389]">(Opsional &mdash; Untuk Birthday Reward)</span></label>
                        <input
                            type="date"
                            name="tanggal_lahir"
                            value="<?php echo e(old('tanggal_lahir')); ?>"
                            max="<?php echo e(now()->subYears(10)->format('Y-m-d')); ?>"
                            class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                        >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tanggal_lahir'];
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <input
                                    :type="tampilSandi ? 'text' : 'password'"
                                    name="password"
                                    required
                                    placeholder="Min. 8 karakter, huruf besar & angka"
                                    class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white pl-4 pr-9 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                                >
                                <button type="button" @click="tampilSandi = !tampilSandi" class="absolute inset-y-0 right-2.5 flex items-center text-[#8C7A6B]" aria-label="Tampilkan Kata Sandi">
                                    <svg x-show="!tampilSandi" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="tampilSandi" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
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
                            <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Konfirmasi Sandi</label>
                            <input
                                :type="tampilSandi ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                placeholder="Ulangi kata sandi"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                        </div>
                    </div>

                    <!-- Mandatory Terms Agreement Checkbox -->
                    <div class="pt-1">
                        <label class="flex items-start gap-2.5 text-xs text-[#5E544C] cursor-pointer">
                            <input type="checkbox" name="setuju_syarat" value="1" <?php if(old('setuju_syarat')): echo 'checked'; endif; ?> required class="mt-0.5 rounded text-[#78533B] border-[#D6CDC2] focus:ring-[#78533B]">
                            <span>Saya menyetujui <a href="<?php echo e(route('pelanggan.syarat')); ?>" target="_blank" class="text-[#78533B] font-semibold hover:underline">Syarat &amp; Ketentuan</a> serta <a href="<?php echo e(route('pelanggan.privasi')); ?>" target="_blank" class="text-[#78533B] font-semibold hover:underline">Kebijakan Privasi</a> Sembada Caffe &amp; Eatery.</span>
                        </label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['setuju_syarat'];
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

                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white py-3.5 text-xs font-bold tracking-wide transition shadow-md cursor-pointer"
                    >
                        Daftar Sebagai Member
                    </button>
                </form>

                <div class="relative text-center my-2">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-[#EFEAE2]"></div></div>
                    <span class="relative bg-white px-3 text-[11px] text-[#9E9389]">atau daftar cepat</span>
                </div>

                <div class="space-y-2.5">
                    <a
                        href="<?php echo e(route('auth.sosial.redirect', 'google')); ?>"
                        class="w-full rounded-full border border-[#EFEAE2] bg-[#FAF7F2]/70 hover:bg-[#FAF7F2] py-2.5 px-4 text-xs font-semibold text-[#1F1A16] flex items-center justify-center gap-2.5 transition"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        </svg>
                        <span>Daftar dengan Google</span>
                    </a>
                    <a
                        href="<?php echo e(route('auth.sosial.redirect', 'apple')); ?>"
                        class="w-full rounded-full border border-[#EFEAE2] bg-[#FAF7F2]/70 hover:bg-[#FAF7F2] py-2.5 px-4 text-xs font-semibold text-[#1F1A16] flex items-center justify-center gap-2.5 transition"
                    >
                        <svg class="w-4 h-4 shrink-0 text-[#1F1A16]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/>
                        </svg>
                        <span>Daftar dengan Apple</span>
                    </a>
                </div>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/auth/daftar.blade.php ENDPATH**/ ?>