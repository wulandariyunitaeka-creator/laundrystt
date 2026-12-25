<?php
// config/laundry.php
return [
    'name' => 'Ayuk Laundry',
    'area' => 'Subang',
    'address' => 'Kp. Sukarandeg, RT.06/RW.03, Gunungsari, Kec. Pagaden, Kabupaten Subang, Jawa Barat 41252',
    'phone' => '081325631300',
    'whatsapp' => '081325631300',   // format 62..., tanpa tanda + atau 0 di depan
    'hours' => 'Tutup pukul 21.00',  // lengkapi jam buka sesuai kenyataan
    'maps_url' => 'https://maps.app.goo.gl/93AmaAh9WqtrzmFt5?g_st=ac',
    'lat' => -6.4915677,
    'lng' => 107.7977132,
    'rating' => 4.8,
    'rating_count' => 16,

    // CONTOH: sesuaikan dengan kebijakan Ayuk Laundry, atau ubah enabled menjadi false
    'reward' => [
        'enabled' => true,
        'stamps_needed' => 5,
        'voucher' => 20000,
    ],

    // Isi hanya dengan ulasan asli pelanggan. Dua baris ini dikutip singkat dari ulasan di Google Maps.
    'testimonials' => [
        ['text' => 'Wangi, rapi, profesional. Pelayanan memuaskan dan harga terjangkau.', 'name' => 'Ulasan Google Maps'],
        ['text' => 'Harum, rapi, bersih, sangat memuaskan.', 'name' => 'Ulasan Google Maps'],
    ],
];