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
            <!-- Left Editorial Coffee Panel (Matches login-desktop.pdf) -->
            <div class="md:col-span-6 bg-[#1F1510] text-[#FAF7F2] p-8 sm:p-11 flex flex-col justify-between relative overflow-hidden">
                <img src="<?php echo e(asset('assets/images/kopi-arenian.jpg')); ?>" alt="Sembada Coffee Ambience" class="absolute inset-0 w-full h-full object-cover opacity-25">
                <div class="absolute inset-0 bg-gradient-to-t from-[#16100C] via-[#1F1510]/85 to-[#1F1510]/70"></div>

                <div class="relative z-10 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-sm text-[#D5B588] text-[10px] font-bold uppercase tracking-[0.18em] border border-white/15">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D5B588]"></span>
                        Klub Kopi &amp; Eatery Nusantara
                    </span>

                    <div class="space-y-3">
                        <p class="font-serif italic text-sm text-[#D5B588]">Kisah &amp; Cita Rasa</p>
                        <h1 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-white">
                            Selamat Datang Kembali di Rumah Kopi Sembada.
                        </h1>
                    </div>

                    <p class="text-xs sm:text-sm text-[#D8CFC6] leading-relaxed font-light">
                        Nikmati kemudahan reservasi meja, pemesanan racikan biji kopi kurasi petani lokal, dan kumpulkan reward member setia di setiap seduhan.
                    </p>
                </div>

                <!-- Bottom Social Proof -->
                <div class="relative z-10 pt-8 mt-8 border-t border-white/10 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2.5">
                        <div class="flex -space-x-1.5">
                            <span class="w-7 h-7 rounded-full bg-[#8C5A3C] border-2 border-[#1F1510] text-[10px] font-bold flex items-center justify-center text-white">B</span>
                            <span class="w-7 h-7 rounded-full bg-[#A67C52] border-2 border-[#1F1510] text-[10px] font-bold flex items-center justify-center text-white">S</span>
                            <span class="w-7 h-7 rounded-full bg-[#D5B588] border-2 border-[#1F1510] text-[10px] font-bold flex items-center justify-center text-[#1F1510]">M</span>
                        </div>
                        <span class="text-[11px] text-[#D8CFC6] font-medium">2,400+ Pecinta Kopi telah bergabung</span>
                    </div>
                    <div class="flex items-center gap-1 text-xs font-bold text-white">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span>4.9 / 5.0</span>
                    </div>
                </div>
            </div>

            <!-- Right Login Form -->
            <div x-data="{ tampilSandi: false, emailVal: <?php echo \Illuminate\Support\Js::from(old('email', ''))->toHtml() ?>, passVal: '' }" class="md:col-span-6 p-8 sm:p-11 flex flex-col justify-center space-y-6 bg-white">
                <!-- Tabs -->
                <div class="grid grid-cols-2 border-b border-[#EFEAE2] text-sm font-bold text-center">
                    <span class="text-[#1F1A16] border-b-2 border-[#78533B] pb-3 cursor-default">
                        Masuk (Login)
                    </span>
                    <a href="<?php echo e(route('daftar')); ?>" class="text-[#9E9389] hover:text-[#1F1A16] transition pb-3">
                        Daftar
                    </a>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('sosial')): ?>
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                        <?php echo e($errors->first('sosial')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('butuh_2fa')): ?>
                    <form method="POST" action="<?php echo e(route('masuk.2fa')); ?>" class="space-y-4 bg-[#FAF7F2] border border-[#EFEAE2] p-6 rounded-2xl">
                        <?php echo csrf_field(); ?>
                        <div class="space-y-1">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider">Verifikasi 2FA Diperlukan</span>
                            <p class="text-xs font-semibold text-[#1F1A16]"><?php echo e(session('butuh_2fa')); ?></p>
                        </div>
                        <input
                            type="text"
                            name="kode_otp"
                            required
                            maxlength="6"
                            autofocus
                            placeholder="••••••"
                            class="w-full rounded-xl border border-[#EFEAE2] bg-white px-4 py-3 text-center font-mono font-bold tracking-[0.4em] text-lg text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none"
                        >
                        <button type="submit" class="w-full rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white py-3 text-xs font-bold uppercase tracking-wider transition shadow-sm">
                            Verifikasi OTP 2FA
                        </button>
                    </form>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(route('masuk.proses')); ?>" class="space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Email</label>
                            <input
                                type="email"
                                name="email"
                                x-model="emailVal"
                                required
                                autocomplete="email"
                                placeholder="Contoh: andi@gmail.com"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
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
                            <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Kata Sandi (Password)</label>
                            <div class="relative">
                                <input
                                    :type="tampilSandi ? 'text' : 'password'"
                                    name="password"
                                    x-model="passVal"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white pl-4 pr-10 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                                >
                                <button
                                    type="button"
                                    @click="tampilSandi = !tampilSandi"
                                    class="absolute inset-y-0 right-3 flex items-center text-[#8C7A6B] hover:text-[#1F1A16]"
                                    aria-label="Tampilkan Kata Sandi"
                                >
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

                        <div class="flex items-center justify-between text-xs pt-1">
                            <label class="flex items-center gap-2 text-[#786E65] cursor-pointer">
                                <input type="checkbox" name="ingat_saya" class="rounded text-[#78533B] border-[#D6CDC2] focus:ring-[#78533B]">
                                <span>Ingat Saya</span>
                            </label>

                            <a href="<?php echo e(route('lupa-sandi')); ?>" class="text-[#78533B] hover:underline font-semibold">
                                Lupa Sandi?
                            </a>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white py-3.5 text-xs font-bold tracking-wide transition shadow-md cursor-pointer"
                        >
                            Masuk Sekarang
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative text-center my-3">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-[#EFEAE2]"></div></div>
                        <span class="relative bg-white px-3 text-[11px] text-[#9E9389]">atau masuk dengan</span>
                    </div>

                    <!-- Social SSO Buttons (Crisp Inline Vector Brand Icons) -->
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
                            <span>Google</span>
                        </a>
                        <a
                            href="<?php echo e(route('auth.sosial.redirect', 'apple')); ?>"
                            class="w-full rounded-full border border-[#EFEAE2] bg-[#FAF7F2]/70 hover:bg-[#FAF7F2] py-2.5 px-4 text-xs font-semibold text-[#1F1A16] flex items-center justify-center gap-2.5 transition"
                        >
                            <svg class="w-4 h-4 shrink-0 text-[#1F1A16]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z"/>
                            </svg>
                            <span>Apple</span>
                        </a>
                    </div>

                    <!-- Subtle Quick-Fill Demo Helper -->
                    <div class="pt-3 border-t border-[#F5F2EB] flex flex-wrap items-center justify-between gap-2 text-[10.5px] text-[#786E65]">
                        <span>Akun uji cepat:</span>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" @click="emailVal = 'rian.pratama@gmail.com'; passVal = 'Sembada#2026'" class="px-2 py-0.5 rounded bg-[#FAF7F2] hover:bg-[#EFEAE2] border border-[#EFEAE2] font-semibold text-[#1F1A16] transition cursor-pointer">Member</button>
                            <button type="button" @click="emailVal = 'kasir@sembadacaffe.id'; passVal = 'Sembada#2026'" class="px-2 py-0.5 rounded bg-[#FAF7F2] hover:bg-[#EFEAE2] border border-[#EFEAE2] font-semibold text-[#1F1A16] transition cursor-pointer">Kasir</button>
                            <button type="button" @click="emailVal = 'admin@sembadacaffe.id'; passVal = 'Sembada#2026'" class="px-2 py-0.5 rounded bg-[#FAF7F2] hover:bg-[#EFEAE2] border border-[#EFEAE2] font-semibold text-[#1F1A16] transition cursor-pointer">Admin</button>
                            <button type="button" @click="emailVal = 'owner@sembadacaffe.id'; passVal = 'Sembada#2026'" class="px-2.5 py-0.5 rounded bg-amber-50 hover:bg-amber-100 border border-amber-300 font-bold text-[#78533B] transition cursor-pointer shadow-xs flex items-center gap-1">
                                <span>👑</span>
                                <span>Owner</span>
                            </button>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/auth/masuk.blade.php ENDPATH**/ ?>