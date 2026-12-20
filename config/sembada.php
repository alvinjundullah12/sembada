<?php

declare(strict_types=1);

return [
    'nama_merek' => 'Sembada Caffe & Eatery',
    'zona_waktu_tampil' => env('APP_DISPLAY_TIMEZONE', 'Asia/Jakarta'),
    'polling_detik' => (int) env('SEMBADA_POLLING_SECONDS', 15),
    'batas_bayar_menit' => (int) env('SEMBADA_PAYMENT_TIMEOUT_MINUTES', 15),
    'batas_retur_jam' => (int) env('SEMBADA_RMA_MAX_HOURS', 2),
    'payment_gateway' => env('PAYMENT_GATEWAY', 'fake'),
    'midtrans' => [
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
        'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        'server_key' => env('MIDTRANS_SERVER_KEY', 'fake-server-key-sembada'),
    ],
    'default_pengaturan' => [
        'nama_toko' => 'Sembada Caffe & Eatery',
        'tagline' => 'Seduhan Hangat, Rasa yang Membumi',
        'alamat_toko' => 'Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520',
        'telepon_toko' => '0812-3456-7890',
        'email_toko' => 'halo@sembadacaffe.id',
        'jam_buka' => '13:00',
        'jam_tutup' => '23:00',
        'pajak_persen' => '11',
        'biaya_layanan' => '2000',
        'radius_maks_km' => '15',
    ],
    'loyalitas' => [
        'rupiah_per_poin' => 10000,
        'nilai_tukar_poin_rupiah' => 500,
        'masa_berlaku_bulan' => 12,
        'tier' => [
            'bronze' => ['min_poin_12_bulan' => 0, 'multiplier' => 1.0, 'label' => 'Bronze'],
            'silver' => ['min_poin_12_bulan' => 250, 'multiplier' => 1.5, 'label' => 'Silver'],
            'gold' => ['min_poin_12_bulan' => 750, 'multiplier' => 2.0, 'label' => 'Gold'],
        ],
    ],
];
