{{-- resources/views/home.blade.php --}}
@php
    $p = config('laundry');
    $wa = fn ($text) => 'https://wa.me/' . $p['whatsapp'] . '?text=' . rawurlencode($text);
    $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $need = (int) $p['reward']['stamps_needed'];
    $have = $stamps['done'] ?? 0;

    // Menu yang tergantung di rel baju (hero)
    $menu = [['#layanan', 'Pilihan Layanan']];
    if ($p['reward']['enabled']) { $menu[] = ['#reward', 'Reward Stamp']; }
    array_push($menu, ['#keuntungan', 'Keuntungan'], ['#cek', 'Cek Status'], ['#langkah', '5 Langkah'],
        ['#fitur', 'Kemudahan'], ['#testimoni', 'Testimoni'], ['#lokasi', 'Lokasi']);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $p['name'] }} - Laundry Bersih, Rapi, dan Wangi di {{ $p['area'] }}</title>
    <meta name="description" content="{{ $p['name'] }} di {{ $p['address'] }}. Cek status cucian online, notifikasi WhatsApp, harga transparan.">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand:#4f6df5; --ink:#111a3a; --soft:#eef2ff; }
        html { scroll-behavior:smooth; }
        body { font-family:'Nunito',sans-serif; color:var(--ink); background:linear-gradient(180deg,#eef2ff 0,#fff 560px); }
        section { padding:64px 0; scroll-margin-top:16px; }
        .hl { color:var(--brand); }
        .mark-y { background:linear-gradient(transparent 62%,#fde68a 62%); }
        .hero h1 { font-weight:800; font-size:clamp(2rem,5vw,3.4rem); line-height:1.15; }
        .btn-brand { background:var(--brand); color:#fff; border:0; border-radius:999px; padding:.7rem 1.6rem; font-weight:700; }
        .btn-brand:hover { background:#3b57e0; color:#fff; }
        .btn-soft { background:#fff; color:var(--brand); border:2px solid #dbe3ff; border-radius:999px; padding:.65rem 1.5rem; font-weight:700; }
        .rail-wrap { margin-top:36px; }
        .rail-svg { width:100%; max-width:1000px; height:auto; font-family:'Nunito',sans-serif; }
        .rail-svg a { cursor:pointer; }
        .rail-svg a:hover g > g:first-of-type path { filter:brightness(.93); }
        @media (max-width:768px) { .rail-wrap { overflow-x:auto; } .rail-svg { min-width:760px; } }
        .h2s { font-weight:800; font-size:clamp(1.6rem,3.5vw,2.3rem); }
        .card-soft { border:0; border-radius:20px; box-shadow:0 8px 30px rgba(79,109,245,.10); height:100%; }
        .tag { font-size:.72rem; letter-spacing:.08em; font-weight:800; color:var(--brand); }
        .badge-svc { align-self:flex-start; background:#fde68a; color:#92400e; font-size:.7rem; font-weight:800; border-radius:999px; padding:.15rem .7rem; margin-bottom:.5rem; }
        .stamp { width:46px; height:46px; border-radius:50%; display:flex; align-items:center; justify-content:center; border:2px dashed #c7d2fe; font-weight:800; color:#94a3b8; }
        .stamp.on { background:var(--brand); border:0; color:#fff; }
        .stamp.voucher { width:auto; padding:0 12px; border-radius:12px; border:2px solid #fbbf24; color:#b45309; }
        .step-no { flex:0 0 44px; width:44px; height:44px; border-radius:50%; background:var(--brand); color:#fff; font-weight:800; display:flex; align-items:center; justify-content:center; }
        .chip { display:inline-block; margin:4px; padding:.5rem 1rem; border-radius:999px; background:var(--soft); color:var(--brand); font-weight:700; }
        footer { background:var(--ink); color:#cbd5e1; padding:32px 0; }
        footer a { color:#fff; }
    </style>
</head>
<body>

{{-- Bar atas sederhana --}}
<div class="container py-3 d-flex justify-content-between align-items-center">
    <strong class="fs-5">{{ $p['name'] }}</strong>
    <div class="d-flex gap-2">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-soft btn-sm">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-soft btn-sm">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-brand btn-sm">Daftar</a>
        @endauth
    </div>
</div>

{{-- 1. HERO --}}
<section class="hero text-center" style="padding-top:40px">
    <div class="container">
        <h1>Laundry Lebih <span class="mark-y">Mudah</span>, Cepat,<br>&amp; Higienis dengan <span class="hl">{{ $p['name'] }}</span>.</h1>
        <p class="mt-3 text-muted">Cucian bersih, rapi, dan wangi. Cek status kapan saja, kabar masuk lewat WhatsApp.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
            <a class="btn btn-brand" target="_blank" rel="noopener" href="{{ $wa('Halo ' . $p['name'] . ', saya mau pesan laundry.') }}">Pesan via WhatsApp</a>
            <a class="btn btn-soft" href="#cek">Cek Status Cucian</a>
        </div>
        @include('partials.rail', ['menu' => $menu])
    </div>
</section>

{{-- 2. PILIHAN LAYANAN --}}
<section id="layanan">
    <div class="container">
        <div class="text-center mb-5">
            <div class="tag">PILIHAN LAYANAN</div>
            <h2 class="h2s">Pilihan Layanan Laundry Sesuai Kebutuhanmu</h2>
            <p class="text-muted">Dari cucian harian kiloan sampai selimut dan sepatu. Harga di bawah ini sama dengan harga yang dipakai kasir saat membuat nota.</p>
        </div>
        <div class="row g-4">
            @forelse($services as $s)
                <div class="col-md-6 col-lg-4"><div class="card card-soft"><div class="card-body d-flex flex-column">
                    @if($s->badge)<span class="badge-svc">{{ $s->badge }}</span>@endif
                    <div class="tag">{{ $s->unit === 'kg' ? 'KILOAN' : 'SATUAN' }}@if($s->duration) &bull; {{ strtoupper($s->duration) }}@endif</div>
                    <h5 class="fw-bold mt-1">{{ $s->name }}</h5>
                    @if($s->description)<p class="text-muted">{{ $s->description }}</p>@endif
                    @if($s->features)
                        <ul class="list-unstyled small mb-3">
                            @foreach(preg_split('/\r\n|\r|\n/', trim($s->features)) as $f)
                                @if(trim($f) !== '')<li><span class="hl fw-bold">&#10003;</span> {{ trim($f) }}</li>@endif
                            @endforeach
                        </ul>
                    @endif
                    <div class="fs-5 fw-bold hl mt-auto mb-3">{{ $rupiah($s->price) }} <small class="text-muted fs-6">/ {{ $s->unit }}</small></div>
                    <a class="btn btn-brand" target="_blank" rel="noopener"
                       href="{{ $wa('Halo ' . $p['name'] . ', saya mau pesan layanan ' . $s->name . '.') }}">Pesan Sekarang</a>
                </div></div></div>
            @empty
                <p class="text-center text-muted">Daftar layanan belum diisi.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 3. PROGRAM REWARD --}}
@if($p['reward']['enabled'])
<section id="reward" style="background:var(--soft)">
    <div class="container"><div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <div class="tag">PROGRAM REWARD PELANGGAN SETIA</div>
            <h2 class="h2s">Kumpulkan {{ $need }} Stamp,<br>Dapatkan Voucher {{ $rupiah($p['reward']['voucher']) }}!</h2>
            <p class="text-muted">Setiap pesanan yang sudah diambil menambah 1 stamp di akun Anda. Setelah {{ $need }} stamp, tunjukkan voucher ke kasir untuk potongan harga.</p>
            @php $steps = [['Pesan', 'Hubungi atau datang langsung'], ['Cuci', 'Cucian dikerjakan'], ['Stamp', 'Otomatis terkumpul'], ['Klaim', 'Diskon ' . $rupiah($p['reward']['voucher'])]]; @endphp
            <div class="row g-3">
                @foreach($steps as $i => [$t, $d])
                    <div class="col-6 d-flex gap-2"><div class="step-no">{{ $i + 1 }}</div><div><strong>{{ $t }}</strong><br><small class="text-muted">{{ $d }}</small></div></div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-6"><div class="card card-soft"><div class="card-body p-4">
            <h5 class="fw-bold">Status Stamp Saya</h5>
            @if($stamps === null)
                <p class="small text-muted mb-2">Masuk sebagai pelanggan untuk melihat stamp Anda. <a href="{{ route('login') }}">Masuk</a></p>
            @else
                <p class="fw-bold mb-2">{{ $have }} / {{ $need }} stamp @if($stamps['vouchers'] > 0)<span class="badge bg-warning text-dark">{{ $stamps['vouchers'] }} voucher siap dipakai</span>@endif</p>
            @endif
            <div class="d-flex flex-wrap gap-2 my-3">
                @for($i = 1; $i <= $need; $i++)
                    <div class="stamp {{ $i <= $have ? 'on' : '' }}">{{ $i <= $have ? '&#10003;' : $i }}</div>
                @endfor
                <div class="stamp voucher">{{ intdiv($p['reward']['voucher'], 1000) }}K Voucher</div>
            </div>
            <div class="progress" style="height:10px"><div class="progress-bar" style="width:{{ $need ? round($have / $need * 100) : 0 }}%;background:var(--brand)"></div></div>
            <small class="text-muted">Voucher dipakai lewat kolom Diskon saat kasir membuat nota.</small>
        </div></div></div>
    </div></div>
</section>
@endif

{{-- 4. KEUNTUNGAN --}}
<section id="keuntungan">
    <div class="container">
        <div class="text-center mb-5">
            <div class="tag">KEUNTUNGAN</div>
            <h2 class="h2s">Keuntungan Laundry di {{ $p['name'] }}</h2>
            <p class="text-muted">Kami ingin urusan cucian Anda ringan: jelas biayanya, jelas statusnya, dan rapi hasilnya.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="card card-soft"><div class="card-body"><h5 class="fw-bold">Hemat Waktu &amp; Tenaga</h5>
                <p class="text-muted mb-0">Titipkan cucian, kami yang mengerjakan. Status bisa dicek dari HP tanpa perlu bertanya.</p></div></div></div>
            <div class="col-md-4"><div class="card card-soft"><div class="card-body"><h5 class="fw-bold">Harga Transparan</h5>
                <p class="text-muted mb-0">Harga per kg dan per satuan tertera jelas di halaman ini. Total dihitung otomatis di nota.</p></div></div></div>
            <div class="col-md-4"><div class="card card-soft"><div class="card-body"><h5 class="fw-bold">Aman &amp; Terpercaya</h5>
                <p class="text-muted mb-0">Rating {{ number_format($p['rating'], 1, ',', '.') }} dari {{ $p['rating_count'] }} ulasan di Google Maps.</p></div></div></div>
        </div>
        <p class="text-center text-muted mt-4">Berlokasi di Gunungsari, Pagaden, {{ $p['area'] }}.</p>
    </div>
</section>

{{-- 5. STATUS PESANAN (cek status sungguhan) --}}
<section id="cek" style="background:var(--soft)">
    <div class="container"><div class="row justify-content-center"><div class="col-lg-8">
        <div class="text-center mb-4">
            <div class="tag">STATUS PESANAN</div>
            <h2 class="h2s">Lacak Cucian Anda</h2>
            <p class="text-muted">Tanpa login. Cukup kode nota atau nomor HP.</p>
        </div>
        <div class="card card-soft mb-4"><div class="card-body">
            <form method="GET" action="{{ route('track') }}#cek" class="row g-2">
                <div class="col-md-5"><input name="nota" value="{{ request('nota') }}" class="form-control" placeholder="Kode nota, contoh INV261225001"></div>
                <div class="col-md-1 text-center align-self-center text-muted">atau</div>
                <div class="col-md-4"><input name="phone" value="{{ request('phone') }}" class="form-control" placeholder="No. HP"></div>
                <div class="col-md-2"><button class="btn btn-brand w-100">Cek</button></div>
            </form>
        </div></div>

        @if($searched)
            @forelse($orders as $o)
                <div class="card card-soft mb-3"><div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $o->invoice_no }}</strong>
                        <span class="badge bg-{{ $o->statusColor() }}">{{ $o->status }}</span>
                    </div>
                    <small class="text-muted">Atas nama {{ \Illuminate\Support\Str::mask($o->customer->name, '*', 2) }}
                        | Masuk {{ $o->created_at->format('d/m/Y') }}
                        @if($o->due_date) | Estimasi {{ $o->due_date->format('d/m/Y') }} @endif</small>
                    @include('partials.progress', ['order' => $o])
                    @if($o->status === 'Selesai')
                        <div class="alert alert-success mb-0">Cucian sudah selesai dan siap diambil.
                            Total {{ $rupiah($o->total) }} ({{ $o->isPaid() ? 'sudah lunas' : 'belum dibayar' }}).</div>
                    @endif
                </div></div>
            @empty
                <div class="alert alert-warning">Pesanan tidak ditemukan. Periksa kembali kode nota atau nomor HP.</div>
            @endforelse
        @endif
    </div></div></div>
</section>

{{-- 6. LAUNDRY SEMUDAH 5 LANGKAH --}}
<section id="langkah">
    <div class="container">
        <div class="text-center mb-5">
            <div class="tag">CARA KERJA</div>
            <h2 class="h2s">Laundry Semudah 5 Langkah</h2>
            <p class="text-muted">Tidak rumit: dari titip sampai ambil, semuanya tercatat.</p>
        </div>
        @php
            $langkah = [
                ['Hubungi atau Datang', 'Pesan lewat WhatsApp atau bawa cucian langsung ke outlet.'],
                ['Cucian Ditimbang dan Dicatat', 'Kasir membuat nota dan Anda menerima kode nota.'],
                ['Cucian Diproses', 'Dicuci, dikeringkan, dan disetrika sesuai layanan yang dipilih.'],
                ['Kabar Masuk ke WhatsApp', 'Saat status Selesai, pesan otomatis dikirim ke nomor Anda.'],
                ['Ambil Cucian Bersih', 'Tunjukkan kode nota, lalu bayar dengan Cash, QRIS, atau Transfer.'],
            ];
        @endphp
        <div class="row justify-content-center"><div class="col-lg-8">
            @foreach($langkah as $i => [$t, $d])
                <div class="d-flex gap-3 mb-4"><div class="step-no">{{ $i + 1 }}</div><div><h6 class="fw-bold mb-1">{{ $t }}</h6><p class="text-muted mb-0">{{ $d }}</p></div></div>
            @endforeach
        </div></div>
    </div>
</section>

{{-- 7. MUDAH DIGUNAKAN (daftar fitur) --}}
<section id="fitur" style="background:var(--soft)">
    <div class="container text-center">
        <div class="tag">KEMUDAHAN</div>
        <h2 class="h2s">Mudah Digunakan, Transparan dari Awal sampai Selesai</h2>
        <p class="text-muted">Sistem digital {{ $p['name'] }} membuat setiap tahap bisa Anda pantau.</p>
        @foreach(['Cek Status Tanpa Login', 'Notifikasi WhatsApp Otomatis', 'Nota Jelas dan Bisa Dicetak', 'Bayar Cash, QRIS, atau Transfer', 'Riwayat Pesanan di Akun Anda', 'Harga Transparan'] as $f)
            <span class="chip">{{ $f }}</span>
        @endforeach
    </div>
</section>

{{-- 8. TESTIMONI --}}
<section id="testimoni">
    <div class="container">
        <div class="text-center mb-5">
            <div class="tag">TESTIMONI</div>
            <h2 class="h2s">Apa Kata Pelanggan Kami</h2>
            <p class="text-muted">Kutipan dari ulasan pelanggan di Google Maps.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($p['testimonials'] as $t)
                <div class="col-md-6 col-lg-4"><div class="card card-soft"><div class="card-body">
                    <p>&ldquo;{{ $t['text'] }}&rdquo;</p>
                    <small class="fw-bold hl">{{ $t['name'] }}</small>
                </div></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- 9. LOKASI (tambahan dari link Google Maps) --}}
<section id="lokasi" style="background:var(--soft)">
    <div class="container"><div class="row g-4 align-items-center">
        <div class="col-lg-5">
            <div class="tag">LOKASI</div>
            <h2 class="h2s">Kunjungi {{ $p['name'] }}</h2>
            <p class="mb-1">{{ $p['address'] }}</p>
            <p class="mb-1">Telepon: <a href="tel:{{ preg_replace('/\D/', '', $p['phone']) }}">{{ $p['phone'] }}</a></p>
            <p class="text-muted">{{ $p['hours'] }}</p>
            <a class="btn btn-brand" target="_blank" rel="noopener" href="{{ $p['maps_url'] }}">Buka di Google Maps</a>
        </div>
        <div class="col-lg-7">
            <iframe title="Peta {{ $p['name'] }}" class="w-100 border-0 rounded-4 shadow-sm" height="340" loading="lazy"
                src="https://maps.google.com/maps?q={{ $p['lat'] }},{{ $p['lng'] }}&z=17&output=embed"></iframe>
        </div>
    </div></div>
</section>

{{-- 10. PENUTUP --}}
<section class="text-center">
    <div class="container">
        <h2 class="h2s">Siap Rasakan Kemudahan<br>Laundry di <span class="hl">{{ $p['name'] }}</span>?</h2>
        <p class="text-muted">Pesan sekarang lewat WhatsApp. Cucian bersih dan wangi siap diambil.</p>
        <a class="btn btn-brand" target="_blank" rel="noopener" href="{{ $wa('Halo ' . $p['name'] . ', saya mau pesan laundry.') }}">Pesan Sekarang via WhatsApp</a>
    </div>
</section>

<footer>
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <div><strong class="text-white">{{ $p['name'] }}</strong><br>{{ $p['address'] }}</div>
        <div>Telepon {{ $p['phone'] }}<br><a href="{{ route('login') }}">Masuk karyawan dan owner</a></div>
    </div>
</footer>

</body>
</html>