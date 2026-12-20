<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/images/logo-sembada.png')); ?>?v=3">
    <title><?php echo e($title ?? 'Dashboard ERP · Sembada Coffee & Eatery'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body
    x-data="{
        sidebarTerbuka: false,
        modalNavTerbuka: false,
        notifTerbuka: false,
        toastPesan: '',
        toastMuncul: false,
        tampilkanToast(pesan) {
            this.toastPesan = pesan;
            this.toastMuncul = true;
            setTimeout(() => this.toastMuncul = false, 3800);
        }
    }"
    @keydown.window.ctrl.k.prevent="modalNavTerbuka = !modalNavTerbuka"
    @keydown.window.meta.k.prevent="modalNavTerbuka = !modalNavTerbuka"
    @toast.window="tampilkanToast($event.detail?.pesan ?? 'Berhasil diperbarui')"
    class="admin-erp min-h-screen bg-[#F6F5F2] text-zinc-900 font-erp antialiased flex"
>
    <?php
        $penggunaAktif = auth()->user();
        $adalahAdmin = $penggunaAktif?->adalahAdmin() ?? false;
        $adalahOwner = $penggunaAktif?->adalahOwner() ?? false;
        $namaPengguna = $penggunaAktif?->nama ?? 'Tim Operasional';
        $inisialPengguna = collect(preg_split('/\s+/', trim($namaPengguna)))
            ->filter()
            ->map(fn (string $kata): string => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->take(2)
            ->implode('');
        if ($inisialPengguna === '') {
            $inisialPengguna = 'SB';
        }
        $peranLabel = $penggunaAktif?->peran?->label() ?? 'Operasional';

        $tabStokAktif = request()->routeIs('admin.stok') ? request()->query('tab', 'stok') : '';
        $outletUtama = \App\Models\Outlet::query()->where('utama', true)->first();
        $pesananPerluTindakan = \App\Models\Pesanan::query()
            ->whereIn('status', [
                \App\Enums\StatusPesanan::MenungguPembayaran->value,
                \App\Enums\StatusPesanan::Lunas->value,
            ])
            ->count();
        $bahanKritisCount = $adalahAdmin
            ? \App\Models\BahanBaku::query()->whereColumn('stok_saat_ini', '<=', 'stok_minimum')->count()
            : 0;
        $totalNotifAdmin = $pesananPerluTindakan + $bahanKritisCount;
    ?>

    <!-- Mobile Backdrop -->
    <div
        x-show="sidebarTerbuka"
        x-cloak
        x-transition.opacity
        @click="sidebarTerbuka = false"
        class="fixed inset-0 bg-zinc-950/50 backdrop-blur-[2px] z-40 lg:hidden"
    ></div>

    <!-- Left Navigation Sidebar -->
    <aside
        :class="sidebarTerbuka ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:sticky top-0 left-0 z-50 h-screen w-[248px] bg-[#161311] text-zinc-300 flex-shrink-0 flex flex-col justify-between border-r border-white/10 transition-transform duration-200 ease-out"
    >
        <div class="flex flex-col flex-1 min-h-0">
            <!-- Brand Header -->
            <div class="h-14 px-4 border-b border-white/10 flex items-center justify-between shrink-0">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-white overflow-hidden shrink-0">
                        <img
                            src="<?php echo e(asset('assets/images/logo-sembada.png')); ?>"
                            alt="Logo Sembada Coffee &amp; Eatery"
                            class="w-full h-full object-contain block"
                        >
                    </div>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight text-white">Sembada</span>
                        <span class="block text-[11px] text-zinc-400">Backoffice ERP</span>
                    </div>
                </a>
                <button type="button" @click="sidebarTerbuka = false" class="lg:hidden p-1.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Scrollable Navigation Links -->
            <nav id="admin-sidebar-nav" class="flex-1 overflow-y-auto px-3 py-3 space-y-3.5 text-[13px] font-medium">
                <!-- GRUP 1: WORKSPACE -->
                <div>
                    <span class="block text-[10.5px] font-semibold uppercase tracking-wider text-zinc-500 px-3 mb-1.5">Workspace</span>
                    <div class="space-y-0.5">
                        <!-- 1. Terminal POS Kasir (Dikunci untuk Owner) -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahOwner): ?>
                            <div title="Akses Terminal POS dikunci untuk Owner (Mode Lihat Saja)" class="flex items-center gap-2.5 px-3 py-2 rounded-lg bg-white/[0.03] border border-white/10 text-zinc-500 mb-2 cursor-not-allowed select-none">
                                <svg class="w-4 h-4 shrink-0 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span class="flex-1 truncate font-semibold text-xs">Terminal POS Kasir</span>
                                <span class="text-[9.5px] px-1.5 py-0.5 rounded bg-zinc-700/60 text-zinc-300 border border-zinc-600/50 font-bold uppercase tracking-wider">Terkunci</span>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo e(route('admin.pos.kasir')); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition bg-[#78533B]/25 hover:bg-[#78533B] border border-[#78533B]/50 text-amber-200 hover:text-white mb-2 shadow-sm group">
                                <svg class="w-4 h-4 shrink-0 text-amber-300 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span class="flex-1 truncate font-semibold text-xs text-white">Terminal POS Kasir</span>
                                <span class="text-[9.5px] px-1.5 py-0.5 rounded bg-emerald-500/25 text-emerald-300 border border-emerald-500/30 font-bold uppercase tracking-wider">POS</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- 2. Dashboard -->
                        <a href="<?php echo e(route('admin.dashboard')); ?>" <?php if(request()->routeIs('admin.dashboard')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span class="flex-1 truncate">Dashboard</span>
                        </a>

                        <!-- 3. Pesanan & Barista -->
                        <a href="<?php echo e(route('admin.pesanan')); ?>" <?php if(request()->routeIs('admin.pesanan*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e(request()->routeIs('admin.pesanan*') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.pesanan*') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            <span class="flex-1 truncate">Pesanan &amp; Barista</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesananPerluTindakan > 0): ?>
                                <span class="px-1.5 py-0.5 rounded-md text-[10.5px] font-bold tabular-nums bg-[#D5B588] text-zinc-950"><?php echo e($pesananPerluTindakan); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>

                        <!-- 4. Penjualan -->
                        <a href="<?php echo e(route('admin.penjualan')); ?>" <?php if(request()->routeIs('admin.penjualan*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e(request()->routeIs('admin.penjualan*') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.penjualan*') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            <span class="flex-1 truncate">Penjualan</span>
                        </a>

                        <!-- 5. Menu & Produk (Menggabungkan Daftar Menu & Kategori Menu) -->
                        <a href="<?php echo e(route('admin.produk')); ?>" <?php if(request()->routeIs('admin.produk*') || request()->routeIs('admin.kategori*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e((request()->routeIs('admin.produk*') || request()->routeIs('admin.kategori*')) ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e((request()->routeIs('admin.produk*') || request()->routeIs('admin.kategori*')) ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <span class="flex-1 truncate">Menu &amp; Produk</span>
                        </a>
                    </div>
                </div>

                <!-- GRUP 2: OPERASIONAL -->
                <div>
                    <span class="block text-[10.5px] font-semibold uppercase tracking-wider text-zinc-500 px-3 mb-1.5">Operasional</span>
                    <div class="space-y-0.5">
                        <!-- 6. Stok & Resep (Menggabungkan Stok Bahan, BOM & Waste) -->
                        <a href="<?php echo e(route('admin.stok')); ?>" <?php if(request()->routeIs('admin.stok*') && request('tab') !== 'po'): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e((request()->routeIs('admin.stok*') && request('tab') !== 'po') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e((request()->routeIs('admin.stok*') && request('tab') !== 'po') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span class="flex-1 truncate">Stok &amp; Resep</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bahanKritisCount > 0): ?>
                                <span class="px-1.5 py-0.5 rounded-md text-[10.5px] font-bold tabular-nums bg-rose-500 text-white" title="<?php echo e($bahanKritisCount); ?> bahan kritis"><?php echo e($bahanKritisCount); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>

                        <!-- 7. Pembelian Supplier (PO & Restock Bahan Masuk) -->
                        <a href="<?php echo e(route('admin.stok', ['tab' => 'po'])); ?>" <?php if(request()->routeIs('admin.stok*') && request('tab') === 'po'): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e((request()->routeIs('admin.stok*') && request('tab') === 'po') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e((request()->routeIs('admin.stok*') && request('tab') === 'po') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="flex-1 truncate">Pembelian Supplier</span>
                        </a>

                        <!-- 8. Pengiriman Kurir -->
                        <a href="<?php echo e(route('admin.pengiriman')); ?>" <?php if(request()->routeIs('admin.pengiriman*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e(request()->routeIs('admin.pengiriman*') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.pengiriman*') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                            <span class="flex-1 truncate">Pengiriman Kurir</span>
                        </a>

                        <!-- 8b. Reservasi Meja -->
                        <?php
                            $reservasiMenungguCount = \App\Models\Reservasi::query()->where('status', 'terkonfirmasi')->count();
                        ?>
                        <a href="<?php echo e(route('admin.reservasi')); ?>" <?php if(request()->routeIs('admin.reservasi*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e(request()->routeIs('admin.reservasi*') ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.reservasi*') ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="flex-1 truncate">Reservasi Meja</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reservasiMenungguCount > 0): ?>
                                <span class="px-1.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-bold"><?php echo e($reservasiMenungguCount); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                    </div>
                </div>

                <!-- GRUP 3: MANAJEMEN -->
                <div>
                    <span class="block text-[10.5px] font-semibold uppercase tracking-wider text-zinc-500 px-3 mb-1.5">Manajemen</span>
                    <div class="space-y-0.5">
                        <!-- 9. Pelanggan & Promo (Menggabungkan Data Member & CRM Voucher) -->
                        <a href="<?php echo e(route('admin.pelanggan')); ?>" <?php if(request()->routeIs('admin.pelanggan*') || request()->routeIs('admin.crm*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e((request()->routeIs('admin.pelanggan*') || request()->routeIs('admin.crm*')) ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e((request()->routeIs('admin.pelanggan*') || request()->routeIs('admin.crm*')) ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span class="flex-1 truncate">Pelanggan &amp; Promo</span>
                        </a>

                        <!-- 10. Tim & Pengaturan (Menggabungkan Manajemen Tim, Metode Pembayaran, Info Outlet & Bantuan) -->
                        <a href="<?php echo e(route('admin.pengaturan')); ?>" <?php if(request()->routeIs('admin.pengaturan*') || request()->routeIs('admin.bantuan*') || request()->routeIs('admin.pembayaran*')): ?> data-sidebar-active="true" <?php endif; ?> class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition <?php echo e((request()->routeIs('admin.pengaturan*') || request()->routeIs('admin.bantuan*') || request()->routeIs('admin.pembayaran*')) ? 'bg-white/10 text-white font-semibold' : 'text-zinc-300 hover:text-white hover:bg-white/[0.05]'); ?>">
                            <svg class="w-4 h-4 shrink-0 <?php echo e((request()->routeIs('admin.pengaturan*') || request()->routeIs('admin.bantuan*') || request()->routeIs('admin.pembayaran*')) ? 'text-[#D5B588]' : 'text-zinc-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="flex-1 truncate">Tim &amp; Pengaturan</span>
                        </a>
                    </div>
                </div>
            </nav>
            <script>
                (function () {
                    var nav = document.getElementById('admin-sidebar-nav');
                    if (!nav) return;

                    var keyScroll = 'sembada_admin_sidebar_scroll';
                    var keyClicked = 'sembada_admin_sidebar_clicked';
                    var pos = null;
                    var fromSidebarClick = false;

                    try {
                        var saved = sessionStorage.getItem(keyScroll);
                        fromSidebarClick = sessionStorage.getItem(keyClicked) === '1';
                        if (saved !== null) {
                            var parsed = parseInt(saved, 10);
                            if (!isNaN(parsed) && parsed >= 0) {
                                pos = parsed;
                                nav.scrollTop = pos;
                            }
                        }
                        if (fromSidebarClick) {
                            sessionStorage.removeItem(keyClicked);
                        }
                    } catch (e) {}

                    var sedangRestore = fromSidebarClick && pos !== null;

                    if (sedangRestore) {
                        var kunciPosisi = function () {
                            if (pos !== null) {
                                nav.scrollTop = pos;
                            }
                        };
                        kunciPosisi();
                        requestAnimationFrame(kunciPosisi);
                        window.addEventListener('DOMContentLoaded', function () {
                            kunciPosisi();
                            requestAnimationFrame(function () {
                                kunciPosisi();
                                sedangRestore = false;
                            });
                        }, { once: true });
                    } else if (!fromSidebarClick) {
                        var selaraskanAktif = function () {
                            var activeLink = nav.querySelector('[data-sidebar-active="true"]');
                            if (!activeLink) return;
                            var navRect = nav.getBoundingClientRect();
                            var itemRect = activeLink.getBoundingClientRect();
                            if (navRect.height > 0 && (itemRect.top < navRect.top || itemRect.bottom > navRect.bottom)) {
                                activeLink.scrollIntoView({ block: 'nearest' });
                            }
                        };
                        selaraskanAktif();
                        window.addEventListener('DOMContentLoaded', selaraskanAktif, { once: true });
                    }

                    var saveTimer = null;
                    var simpanPosisi = function () {
                        try { sessionStorage.setItem(keyScroll, String(nav.scrollTop)); } catch (e) {}
                    };

                    nav.addEventListener('scroll', function () {
                        if (sedangRestore) return;
                        if (saveTimer) clearTimeout(saveTimer);
                        saveTimer = setTimeout(simpanPosisi, 40);
                    }, { passive: true });

                    nav.addEventListener('click', function (e) {
                        if (e.target && e.target.closest('a')) {
                            try {
                                sessionStorage.setItem(keyScroll, String(nav.scrollTop));
                                sessionStorage.setItem(keyClicked, '1');
                            } catch (err) {}
                        }
                    });

                    window.addEventListener('pagehide', function () {
                        if (!sedangRestore) {
                            simpanPosisi();
                        }
                    });
                })();
            </script>
        </div>

        <!-- Bottom Outlet & Account Footer -->
        <div class="p-3 border-t border-white/10 space-y-2 shrink-0">
            <div class="px-3 py-2 rounded-lg bg-white/[0.04] border border-white/[0.07]">
                <div class="flex items-center justify-between text-[11px] text-zinc-400">
                    <span>Outlet Aktif</span>
                    <span class="inline-flex items-center gap-1.5 text-emerald-400 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Online
                    </span>
                </div>
                <p class="text-xs font-medium text-zinc-100 truncate mt-0.5"><?php echo e($outletUtama?->nama ?? 'Sembada · Pusat'); ?></p>
                <a href="<?php echo e(route('beranda')); ?>" target="_blank" class="mt-1 inline-flex items-center gap-1 text-xs text-zinc-400 hover:text-[#D5B588] transition">
                    <span>Buka Etalase</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>

            <div class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg <?php echo e($penggunaAktif?->adalahOwner() ? 'bg-gradient-to-r from-[#D5B588]/15 to-transparent border border-[#D5B588]/30' : 'bg-white/[0.03]'); ?>">
                <div class="w-8 h-8 rounded-lg <?php echo e($penggunaAktif?->adalahOwner() ? 'bg-gradient-to-br from-[#D5B588] to-[#99774B] text-zinc-950 font-bold' : 'bg-[#78533B] text-white'); ?> flex items-center justify-center font-semibold text-xs shrink-0 shadow-sm">
                    <?php echo e($inisialPengguna); ?>

                </div>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="text-[13px] font-medium text-white truncate flex items-center gap-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($penggunaAktif?->adalahOwner()): ?> <span title="Founder & Owner">👑</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span><?php echo e($namaPengguna); ?></span>
                    </p>
                    <p class="text-[11px] <?php echo e($penggunaAktif?->adalahOwner() ? 'text-[#D5B588] font-bold' : 'text-zinc-400'); ?> truncate">
                        <?php echo e($penggunaAktif?->adalahOwner() ? 'Owner / Founder' : $peranLabel); ?>

                    </p>
                </div>
                <form method="POST" action="<?php echo e(route('keluar')); ?>" onsubmit="try{sessionStorage.removeItem('sembada_admin_sidebar_scroll');sessionStorage.removeItem('sembada_admin_sidebar_clicked');}catch(e){}">
                    <?php echo csrf_field(); ?>
                    <button type="submit" title="Keluar dari Sesi" class="p-1.5 rounded-lg text-zinc-400 hover:text-rose-400 hover:bg-white/10 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Crisp Header Topbar -->
        <header class="h-14 bg-white border-b border-zinc-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 flex-1 max-w-md">
                <button type="button" @click="sidebarTerbuka = true" class="lg:hidden p-2 rounded-lg border border-zinc-200 text-zinc-700 hover:bg-zinc-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <form action="<?php echo e(route('admin.pesanan')); ?>" method="GET" class="flex-1 relative">
                    <input
                        type="text"
                        name="cari"
                        value="<?php echo e(request('cari')); ?>"
                        placeholder="Cari kode pesanan atau pelanggan..."
                        class="w-full pl-9 pr-14 py-1.5 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:ring-1 focus:ring-[#78533B] focus:outline-none transition"
                    >
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <button type="button" @click="modalNavTerbuka = true" class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded border border-zinc-200 bg-white text-[11px] font-mono text-zinc-500 absolute right-2 top-1.5 hover:border-zinc-300">
                        Ctrl+K
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-3">
                <?php if (isset($component)) { $__componentOriginal0522126f4abc90d2a9ec5a5dd4245883 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.live-timestamp','data' => ['variant' => 'light']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('live-timestamp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'light']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883)): ?>
<?php $attributes = $__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883; ?>
<?php unset($__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0522126f4abc90d2a9ec5a5dd4245883)): ?>
<?php $component = $__componentOriginal0522126f4abc90d2a9ec5a5dd4245883; ?>
<?php unset($__componentOriginal0522126f4abc90d2a9ec5a5dd4245883); ?>
<?php endif; ?>

                <!-- Notification Dropdown -->
                <div class="relative">
                    <button type="button" @click="notifTerbuka = !notifTerbuka" class="w-9 h-9 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 flex items-center justify-center text-zinc-600 relative transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalNotifAdmin > 0): ?>
                            <span class="min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-semibold tabular-nums flex items-center justify-center absolute -top-1 -right-1">
                                <?php echo e(min(99, $totalNotifAdmin)); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>

                    <div
                        x-show="notifTerbuka"
                        x-cloak
                        @click.outside="notifTerbuka = false"
                        class="absolute right-0 mt-2 w-80 bg-white rounded-xl border border-zinc-200 shadow-lg p-4 space-y-2.5 z-50 text-sm"
                    >
                        <div class="flex items-center justify-between border-b border-zinc-100 pb-2.5">
                            <span class="font-semibold text-zinc-900">Pantauan Operasional</span>
                            <span class="text-xs text-[#78533B] font-medium tabular-nums"><?php echo e($totalNotifAdmin); ?> perlu tindak</span>
                        </div>
                        <a href="<?php echo e(route('admin.pesanan')); ?>" class="flex items-center justify-between p-2.5 rounded-lg bg-zinc-50 hover:bg-zinc-100 transition">
                            <div>
                                <p class="text-[13px] font-medium text-zinc-900">Pesanan Aktif / Pending</p>
                                <p class="text-xs text-zinc-500">Menunggu bayar atau antre racik</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-semibold text-xs tabular-nums"><?php echo e($pesananPerluTindakan); ?></span>
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahAdmin): ?>
                            <a href="<?php echo e(route('admin.stok')); ?>" class="flex items-center justify-between p-2.5 rounded-lg bg-zinc-50 hover:bg-zinc-100 transition">
                                <div>
                                    <p class="text-[13px] font-medium text-zinc-900">Bahan Baku Kritis</p>
                                    <p class="text-xs text-zinc-500">Di bawah batas safety stock</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 font-semibold text-xs tabular-nums"><?php echo e($bahanKritisCount); ?></span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Compact Role Pill -->
                <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-zinc-200 text-xs">
                    <span class="font-medium text-zinc-700 truncate max-w-[240px]"><?php echo e($namaPengguna); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($penggunaAktif?->adalahOwner()): ?>
                        <span class="px-2.5 py-0.5 rounded-md bg-[#D5B588]/20 text-[#78533B] font-bold border border-[#D5B588]/40 flex items-center gap-1">
                            <span>👑</span>
                            <span>Owner &amp; Founder</span>
                        </span>
                    <?php elseif($penggunaAktif?->adalahAdmin()): ?>
                        <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-zinc-700 font-medium">Administrator</span>
                    <?php else: ?>
                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-medium border border-emerald-200">Kasir &amp; Barista</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main id="admin-main-content" class="flex-1 p-5 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto space-y-6">
            <?php if (isset($component)) { $__componentOriginaladbdd8ac1ea86a411f340473ab665c0d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.luxury-toast','data' => ['theme' => 'admin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('luxury-toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['theme' => 'admin']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d)): ?>
<?php $attributes = $__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d; ?>
<?php unset($__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaladbdd8ac1ea86a411f340473ab665c0d)): ?>
<?php $component = $__componentOriginaladbdd8ac1ea86a411f340473ab665c0d; ?>
<?php unset($__componentOriginaladbdd8ac1ea86a411f340473ab665c0d); ?>
<?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahOwner): ?>
                <div class="rounded-xl border border-amber-300/80 bg-amber-50/90 px-4 py-2.5 flex items-center justify-between gap-3 text-xs text-amber-950">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span><strong>Mode Lihat Saja (Owner):</strong> Tampilan dashboard sama dengan Admin, namun seluruh aksi tambah, ubah, hapus, dan Terminal POS dikunci.</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-md bg-amber-200/70 text-amber-900 font-semibold shrink-0">Read-Only</span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php echo e($slot); ?>

        </main>
    </div>

    <!-- Quick Jump Command Modal (Ctrl+K) -->
    <div
        x-show="modalNavTerbuka"
        x-cloak
        x-transition.opacity
        @click.self="modalNavTerbuka = false"
        @keydown.escape.window="modalNavTerbuka = false"
        class="fixed inset-0 z-50 flex items-start justify-center pt-20 bg-zinc-950/45 backdrop-blur-[2px] p-4"
    >
        <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
            <div class="px-4 py-3 border-b border-zinc-100 flex items-center justify-between">
                <span class="font-semibold text-zinc-900">Navigasi Cepat ERP</span>
                <button type="button" @click="modalNavTerbuka = false" class="px-1.5 py-0.5 rounded border border-zinc-200 text-xs font-mono text-zinc-500 hover:text-zinc-900">Esc</button>
            </div>
            <div class="p-3 grid grid-cols-2 gap-1.5 text-[13px] font-medium">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahOwner): ?>
                    <span class="px-3 py-2 rounded-lg bg-zinc-100 text-zinc-400 font-semibold cursor-not-allowed">🔒 Terminal POS Kasir</span>
                <?php else: ?>
                    <a href="<?php echo e(route('admin.pos.kasir')); ?>" class="px-3 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-900 font-semibold transition">Terminal POS Kasir</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Dashboard</a>
                <a href="<?php echo e(route('admin.pesanan')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Pesanan &amp; Barista</a>
                <a href="<?php echo e(route('admin.penjualan')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Penjualan &amp; Void</a>
                <a href="<?php echo e(route('admin.produk')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Menu &amp; Produk</a>
                <a href="<?php echo e(route('admin.stok')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Stok &amp; Resep</a>
                <a href="<?php echo e(route('admin.stok', ['tab' => 'po'])); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Pembelian Supplier</a>
                <a href="<?php echo e(route('admin.pengiriman')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Pengiriman Kurir</a>
                <a href="<?php echo e(route('admin.pelanggan')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Pelanggan &amp; Promo</a>
                <a href="<?php echo e(route('admin.pengaturan')); ?>" class="px-3 py-2 rounded-lg hover:bg-zinc-100 text-zinc-800 transition">Tim &amp; Pengaturan</a>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div
        x-show="toastMuncul"
        x-cloak
        x-transition
        class="fixed bottom-5 right-5 z-50 bg-zinc-900 text-white px-4 py-2.5 rounded-lg shadow-lg border border-zinc-800 text-[13px] font-medium flex items-center gap-2.5"
    >
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span x-text="toastPesan"></span>
    </div>

    <?php echo str_replace(
        'data-update-uri="' . app('livewire')->getUpdateUri() . '"',
        'data-update-uri="' . e(url('/livewire/update')) . '"',
        \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts()
    ); ?>


    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahOwner): ?>
        <script>
            (function () {
                function kunciFormOwner() {
                    var main = document.getElementById('admin-main-content');
                    if (!main) return;
                    main.querySelectorAll('form').forEach(function (form) {
                        var method = (form.getAttribute('method') || 'GET').toUpperCase();
                        if (method !== 'GET') {
                            form.addEventListener('submit', function (e) {
                                e.preventDefault();
                                window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: 'Akses dikunci: Owner hanya dapat melihat data.' } }));
                            });
                            form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])').forEach(function (btn) {
                                btn.disabled = true;
                                btn.classList.add('opacity-50', 'cursor-not-allowed');
                                btn.title = 'Dikunci untuk Owner (Mode Lihat Saja)';
                            });
                        }
                    });
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', kunciFormOwner);
                } else {
                    kunciFormOwner();
                }
                document.addEventListener('livewire:navigated', kunciFormOwner);
            })();
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/layouts/admin.blade.php ENDPATH**/ ?>