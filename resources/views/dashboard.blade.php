{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Pesanan hari ini', $stats['orders_today'], 'primary'],
            ['Belum selesai', $stats['pending'], 'warning'],
            ['Terlambat', $stats['late'], 'danger'],
            ['Selesai, belum diambil', $stats['uncollected'], 'info'],
        ];
    @endphp
    @foreach($cards as [$label, $value, $color])
        <div class="col-6 col-lg-3"><div class="card shadow-sm border-{{ $color }}"><div class="card-body">
            <div class="text-muted small">{{ $label }}</div><div class="fs-3 fw-bold">{{ $value }}</div>
        </div></div></div>
    @endforeach
    @isset($stats['income_today'])
        <div class="col-12"><div class="card shadow-sm border-success"><div class="card-body">
            <div class="text-muted small">Pemasukan hari ini</div>
            <div class="fs-3 fw-bold">Rp {{ number_format($stats['income_today'], 0, ',', '.') }}</div>
        </div></div></div>
    @endisset
</div>

@if($chart)
<div class="card shadow-sm mb-4"><div class="card-body">
    <h6>Pendapatan 7 hari terakhir</h6>
    <canvas id="incomeChart" height="90"></canvas>
</div></div>
@endif

<div class="card shadow-sm"><div class="card-header">Pesanan terbaru</div>
<table class="table mb-0">
    @foreach($recent as $o)
        <tr>
            <td><a href="{{ route('orders.show', $o) }}">{{ $o->invoice_no }}</a></td>
            <td>{{ $o->customer->name }}</td>
            <td><span class="badge bg-{{ $o->statusColor() }}">{{ $o->status }}</span></td>
            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
        </tr>
    @endforeach
</table></div>
@endsection

@if($chart)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('incomeChart'), {
    type: 'bar',
    data: {
        labels: @json($chart['labels']),
        datasets: [{ label: 'Pemasukan (Rp)', data: @json($chart['data']), backgroundColor: '#0d6efd' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
@endif