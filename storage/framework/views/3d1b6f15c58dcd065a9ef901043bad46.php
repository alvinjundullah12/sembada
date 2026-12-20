<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk-Resmi-<?php echo e($pesanan->kode); ?> - Sembada Coffee &amp; Eatery</title>
    <style>
        @page {
            margin: 15mm 12mm 15mm 12mm;
        }
        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #241A14;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        .uppercase { text-transform: uppercase; }

        .receipt-card {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            border-bottom: 1.5px dashed #A38F80;
            padding-bottom: 12px;
            margin-bottom: 12px;
        }
        .brand-title {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 4px 0 2px 0;
            color: #1F1510;
        }
        .brand-sub {
            font-size: 8.5px;
            color: #61554C;
            margin: 2px 0;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9.5px;
        }
        .meta-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }
        .meta-label {
            color: #70655B;
            width: 32%;
        }
        .meta-value {
            color: #1F1510;
            font-weight: 600;
        }

        .divider {
            border-top: 1.5px dashed #A38F80;
            margin: 10px 0;
        }
        .divider-solid {
            border-top: 1.5px solid #241A14;
            margin: 8px 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            margin-bottom: 8px;
        }
        .items-table th {
            text-align: left;
            padding: 6px 0;
            border-bottom: 1px solid #D5C9BE;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #61554C;
        }
        .items-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .item-name {
            font-weight: bold;
            color: #1F1510;
        }
        .item-variant {
            font-size: 8.5px;
            color: #70655B;
            margin-top: 1px;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            margin-top: 4px;
        }
        .totals-table td {
            padding: 3px 0;
        }

        .grand-total {
            font-size: 13px;
            font-weight: bold;
            color: #1F1510;
            padding-top: 6px !important;
            padding-bottom: 6px !important;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid #059669;
            background-color: #ECFDF5;
            color: #065F46;
            font-size: 8.5px;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .footer {
            text-align: center;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1.5px dashed #A38F80;
            font-size: 8.5px;
            color: #70655B;
        }
    </style>
</head>
<body>
    <?php
        $logoFile = public_path('assets/images/logo-sembada.png');
        $logoBase64 = is_file($logoFile) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoFile)) : null;
    ?>

    <div class="receipt-card">
        <!-- Header -->
        <div class="header">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoBase64): ?>
                <img src="<?php echo e($logoBase64); ?>" alt="Logo" style="width: 44px; height: 44px; border-radius: 50%; display: block; margin: 0 auto 5px auto;">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="brand-title">SEMBADA COFFEE &amp; EATERY</div>
            <div class="brand-sub"><?php echo e(pengaturan_situs('alamat_toko')); ?></div>
            <div class="brand-sub">WhatsApp / Concierge: <?php echo e(pengaturan_situs('telepon_toko', '+62 822-9919-8848')); ?></div>
            <div class="brand-sub" style="font-weight: bold; margin-top: 4px; letter-spacing: 0.5px;">STRUK TRANSAKSI RESMI</div>
        </div>

        <!-- Metadata -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">No. Transaksi</td>
                <td class="meta-value font-mono">#<?php echo e($pesanan->kode); ?></td>
            </tr>
            <tr>
                <td class="meta-label">Waktu Transaksi</td>
                <td class="meta-value"><?php echo e(waktu_wib($pesanan->dibuat_pada)); ?></td>
            </tr>
            <tr>
                <td class="meta-label">Nama Pelanggan</td>
                <td class="meta-value"><?php echo e($pesanan->nama_pemesan); ?></td>
            </tr>
            <tr>
                <td class="meta-label">Opsi Layanan</td>
                <td class="meta-value">
                    <?php echo e($pesanan->jenis_layanan->label()); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->meja): ?>
                        (Meja <?php echo e($pesanan->meja->nomor_meja); ?>)
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
            <tr>
                <td class="meta-label">Metode Bayar</td>
                <td class="meta-value"><?php echo e($pesanan->metode_bayar->label()); ?></td>
            </tr>
            <tr>
                <td class="meta-label">Status Pesanan</td>
                <td class="meta-value">
                    <span class="status-badge"><?php echo e(strtoupper($pesanan->status->label())); ?></span>
                </td>
            </tr>
        </table>

        <!-- Itemized List -->
        <div class="divider"></div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 60%;">Menu &amp; Porsi</th>
                    <th class="text-right" style="width: 18%;">Satuan</th>
                    <th class="text-right" style="width: 22%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pesanan->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div class="item-name"><?php echo e($item->qty); ?>x <?php echo e($item->nama_produk_snapshot); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nama_varian_snapshot || !empty($item->modifier_snapshot)): ?>
                                <div class="item-variant">
                                    <?php echo e($item->nama_varian_snapshot); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item->modifier_snapshot)): ?>
                                        &bull; <?php echo e(collect($item->modifier_snapshot)->filter()->implode(', ')); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-right"><?php echo e(format_rupiah($item->harga_satuan)); ?></td>
                        <td class="text-right font-bold"><?php echo e(format_rupiah($item->subtotal)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <div class="divider"></div>

        <!-- Financial Summary -->
        <table class="totals-table">
            <tr>
                <td class="meta-label">Subtotal Menu</td>
                <td class="text-right font-bold"><?php echo e(format_rupiah($pesanan->subtotal)); ?></td>
            </tr>
            <tr>
                <td class="meta-label">Pajak PB1 (10%) &amp; Layanan</td>
                <td class="text-right"><?php echo e(format_rupiah($pesanan->pajak + $pesanan->biaya_layanan)); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->biaya_pengiriman > 0): ?>
                <tr>
                    <td class="meta-label">Ongkos Kirim</td>
                    <td class="text-right"><?php echo e(format_rupiah($pesanan->biaya_pengiriman)); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->diskon > 0): ?>
                <tr>
                    <td class="meta-label" style="color: #059669;">Diskon Voucher</td>
                    <td class="text-right font-bold" style="color: #059669;">-<?php echo e(format_rupiah($pesanan->diskon)); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <tr>
                <td colspan="2"><div class="divider-solid"></div></td>
            </tr>
            <tr>
                <td class="grand-total uppercase">TOTAL PEMBAYARAN</td>
                <td class="text-right grand-total"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 2px 0; font-weight: bold; color: #1F1510;">TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
            <p style="margin: 2px 0;">Struk ini merupakan bukti pembayaran sah yang dikeluarkan oleh Sistem Kasir ERP Sembada.</p>
            <p style="margin: 3px 0; font-family: monospace; font-size: 8px; color: #8A7C72;">Ref: <?php echo e(md5($pesanan->kode . '|sembada')); ?></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/pdf/struk.blade.php ENDPATH**/ ?>