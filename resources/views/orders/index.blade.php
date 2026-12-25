{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Daftar Pesanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Pesanan</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ $q }}" class="form-control" placeholder="Cari nota, nama, atau HP"></div>
    <div class="col-md-3"><select name="status" class="form-select">
        <option value="">Semua status</option>
        @foreach($statuses as $s)<option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach
    </select></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Nota</th><th>Pelanggan</th><th>Tanggal</th><th class="text-end">Total</th><th>Bayar</th><th>Status</th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr>
            <td><a href="{{ route('orders.show', $o) }}">{{ $o->invoice_no }}</a></td>
            <td>{{ $o->customer->name }}<br><small class="text-muted">{{ $o->customer->phone }}</small></td>
            <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>{!! $o->isPaid() ? '<span class="badge bg-success">Lunas</span>' : '<span class="badge bg-danger">Belum</span>' !!}</td>
            <td><span class="badge bg-{{ $o->statusColor() }}">{{ $o->status }}</span>
                @if($o->isLate())<span class="badge bg-danger">Terlambat</span>@endif</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
