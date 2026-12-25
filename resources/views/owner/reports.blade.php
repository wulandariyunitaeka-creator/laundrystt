{{-- resources/views/owner/reports.blade.php --}}
@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Laporan Keuangan</h4>
    <form method="GET"><input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()" class="form-control"></form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card border-success shadow-sm"><div class="card-body">
        <div class="text-muted small">Pemasukan</div><div class="fs-4 fw-bold">Rp {{ number_format($income, 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-4"><div class="card border-danger shadow-sm"><div class="card-body">
        <div class="text-muted small">Pengeluaran</div><div class="fs-4 fw-bold">Rp {{ number_format($expense, 0, ',', '.') }}</div></div></div></div>
    <div class="col-md-4"><div class="card border-primary shadow-sm"><div class="card-body">
        <div class="text-muted small">Laba bersih</div><div class="fs-4 fw-bold">Rp {{ number_format($profit, 0, ',', '.') }}</div></div></div></div>
</div>

<p class="text-muted">Per metode bayar:
    @forelse($byMethod as $m => $v) <span class="badge bg-secondary">{{ $m }}: Rp {{ number_format($v, 0, ',', '.') }}</span> @empty - @endforelse
</p>

<div class="card shadow-sm mb-4"><div class="card-header">Rincian harian</div>
<table class="table table-sm mb-0">
    <thead><tr><th>Tanggal</th><th class="text-end">Pesanan lunas</th><th class="text-end">Pemasukan</th><th class="text-end">Pengeluaran</th></tr></thead>
    <tbody>
    @foreach($days as $d)
        @continue($d['orders'] === 0 && $d['expense'] === 0)
        <tr><td>{{ $d['date']->format('d/m/Y') }}</td><td class="text-end">{{ $d['orders'] }}</td>
            <td class="text-end">{{ number_format($d['income'], 0, ',', '.') }}</td>
            <td class="text-end">{{ number_format($d['expense'], 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
</table></div>

<div class="row g-3">
    <div class="col-lg-6"><div class="card shadow-sm"><div class="card-header">Cucian selesai, belum diambil</div>
    <table class="table table-sm mb-0">
        @forelse($uncollected as $o)
            <tr><td><a href="{{ route('orders.show', $o) }}">{{ $o->invoice_no }}</a></td><td>{{ $o->customer->name }}</td>
                <td>{{ $o->updated_at->diffForHumans() }}</td></tr>
        @empty
            <tr><td class="text-muted">Tidak ada.</td></tr>
        @endforelse
    </table></div></div>
    <div class="col-lg-6"><div class="card shadow-sm"><div class="card-header">Belum dibayar</div>
    <table class="table table-sm mb-0">
        @forelse($unpaid as $o)
            <tr><td><a href="{{ route('orders.show', $o) }}">{{ $o->invoice_no }}</a></td><td>{{ $o->customer->name }}</td>
                <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td class="text-muted">Tidak ada.</td></tr>
        @endforelse
    </table></div></div>
</div>
@endsection