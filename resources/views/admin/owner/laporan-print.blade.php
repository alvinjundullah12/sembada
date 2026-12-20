<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Eksekutif Sembada - {{ $mulai->format('d/m/Y') }} s.d {{ $selesai->format('d/m/Y') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 20mm 15mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1a1a1a;
            font-size: 11pt;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .header {
            border-bottom: 2px solid #78533B;
            padding-bottom: 12px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .brand {
            font-size: 18pt;
            font-weight: bold;
            color: #78533B;
            letter-spacing: 0.5px;
        }
        .subtitle {
            font-size: 9pt;
            color: #666;
            margin-top: 2px;
        }
        .doc-title {
            text-align: right;
        }
        .doc-title h2 {
            margin: 0;
            font-size: 13pt;
            color: #1a1a1a;
            text-transform: uppercase;
        }
        .meta-box {
            background: #fbf9f6;
            border: 1px solid #ebd8c0;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 9.5pt;
            display: flex;
            justify-content: space-between;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9pt;
        }
        th, td {
            padding: 6px 8px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f5f0eb;
            color: #523b2b;
            font-weight: 600;
            text-align: left;
            text-transform: uppercase;
            font-size: 8pt;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: 'Courier New', Courier, monospace; }
        .summary-card {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        .kpi-tile {
            flex: 1;
            border: 1px solid #e0d5c5;
            border-radius: 6px;
            padding: 8px 10px;
            background: #faf7f2;
        }
        .kpi-label { font-size: 7.5pt; text-transform: uppercase; color: #777; font-weight: bold; }
        .kpi-val { font-size: 12pt; font-weight: bold; color: #78533B; margin-top: 2px; }
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .sig-box {
            width: 200px;
            text-align: center;
            font-size: 9pt;
        }
        .sig-line {
            border-bottom: 1px solid #333;
            margin-top: 55px;
            margin-bottom: 4px;
        }
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #2b241e; color: #fff; padding: 10px 20px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <span><strong>Pratinjau Cetak Laporan Eksekutif Sembada ERP</strong> &mdash; Tekan tombol untuk mencetak atau simpan sebagai PDF.</span>
        <div>
            <button onclick="window.print()" style="background: #D5B588; color: #161311; font-weight: bold; border: none; padding: 6px 16px; border-radius: 4px; cursor: pointer; font-size: 12px;">Cetak / PDF</button>
            <button onclick="window.close()" style="background: #444; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; margin-left: 6px;">Tutup</button>
        </div>
    </div>

    <div class="header">
        <div>
            <div class="brand">SEMBADA COFFEE &amp; EATERY</div>
            <div class="subtitle">Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kramat Jati, Jakarta Timur 13520</div>
            <div class="subtitle">Sistem Terintegrasi ERP &amp; Rekonsiliasi Finansial Outlet</div>
        </div>
        <div class="doc-title">
            <h2>Laporan Kinerja Finansial</h2>
            <div class="subtitle">Dokumen Resmi Eksekutif &amp; Direksi</div>
        </div>
    </div>

    <div class="meta-box">
        <div>
            <strong>Periode Analisis:</strong> {{ $mulai->translatedFormat('d F Y') }} s/d {{ $selesai->translatedFormat('d F Y') }}<br>
            <strong>Status Transaksi:</strong> Sukses &amp; Lunas (Termasuk Takeaway &amp; Delivery)
        </div>
        <div style="text-align: right;">
            <strong>Waktu Cetak:</strong> {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB<br>
            <strong>Otorisasi:</strong> Owner &amp; Founder Sembada
        </div>
    </div>

    <!-- KPI Tiles -->
    <div class="summary-card">
        <div class="kpi-tile">
            <div class="kpi-label">Total Omzet Kotor</div>
            <div class="kpi-val">Rp {{ number_format($daftarPesanan->sum('subtotal'), 0, ',', '.') }}</div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-label">Diskon &amp; Promo</div>
            <div class="kpi-val" style="color: #c53030;">-Rp {{ number_format($daftarPesanan->sum('diskon'), 0, ',', '.') }}</div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-label">Pendapatan Bersih</div>
            <div class="kpi-val" style="color: #276749;">Rp {{ number_format($daftarPesanan->sum('total_akhir'), 0, ',', '.') }}</div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-label">Total Transaksi</div>
            <div class="kpi-val">{{ $daftarPesanan->count() }} Order</div>
        </div>
    </div>

    <!-- Table of Orders -->
    <table>
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">No</th>
                <th style="width: 90px;">Kode Pesanan</th>
                <th>Waktu Transaksi</th>
                <th>Layanan</th>
                <th>Metode Bayar</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Diskon</th>
                <th class="text-right">Pajak</th>
                <th class="text-right">Total Akhir</th>
                <th>Kasir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPesanan as $idx => $p)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-mono"><strong>{{ $p->kode }}</strong></td>
                    <td>{{ $p->dibuat_pada?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $p->jenis_layanan?->label() ?? 'Dine-In' }}</td>
                    <td>{{ strtoupper($p->metode_bayar?->value ?? 'QRIS') }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($p->subtotal, 0, ',', '.') }}</td>
                    <td class="text-right font-mono text-danger">{{ $p->diskon > 0 ? '-Rp ' . number_format($p->diskon, 0, ',', '.') : '-' }}</td>
                    <td class="text-right font-mono">Rp {{ number_format($p->pajak, 0, ',', '.') }}</td>
                    <td class="text-right font-mono"><strong>Rp {{ number_format($p->total_akhir, 0, ',', '.') }}</strong></td>
                    <td>{{ $p->kasir?->nama ?? 'Online System' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 20px; color: #888;">Tidak ada catatan transaksi pada rentang periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #fbf9f6; font-weight: bold;">
                <td colspan="5" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right font-mono">Rp {{ number_format($daftarPesanan->sum('subtotal'), 0, ',', '.') }}</td>
                <td class="text-right font-mono">-Rp {{ number_format($daftarPesanan->sum('diskon'), 0, ',', '.') }}</td>
                <td class="text-right font-mono">Rp {{ number_format($daftarPesanan->sum('pajak'), 0, ',', '.') }}</td>
                <td class="text-right font-mono" style="color: #78533B;">Rp {{ number_format($daftarPesanan->sum('total_akhir'), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="signature-section">
        <div class="sig-box">
            Disusun Oleh,<br>
            <strong>Store Administrator</strong>
            <div class="sig-line"></div>
            ( Bagas Adhitama )
        </div>
        <div class="sig-box">
            Mengetahui &amp; Menyetujui,<br>
            <strong>Owner &amp; Direktur Sembada</strong>
            <div class="sig-line"></div>
            ( Danang Sembada )
        </div>
    </div>
</body>
</html>
