{{-- resources/views/portal/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Nota ' . $order->invoice_no)
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h5>{{ $order->invoice_no }} <span class="badge bg-{{ $order->statusColor() }}">{{ $order->status }}</span></h5>
    @include('partials.progress', ['order' => $order])
    <table class="table table-sm">
        <thead><tr><th>Layanan</th><th class="text-end">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
        @foreach($order->items as $it)
            <tr><td>{{ $it->service->name }}</td>
                <td class="text-end">{{ rtrim(rtrim($it->qty, '0'), '.') }} {{ $it->service->unit }}</td>
                <td class="text-end">{{ number_format($it->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
        <tr class="fw-bold"><td colspan="2" class="text-end">Total (setelah diskon)</td><td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
    </table>
    <p class="mb-1">Pembayaran: <strong>{{ $order->isPaid() ? 'Lunas (' . $order->payment_method . ')' : 'Belum lunas' }}</strong></p>
    @if($order->due_date)<p class="mb-1">Estimasi selesai: {{ $order->due_date->format('d/m/Y') }}</p>@endif
    <a href="{{ route('portal.orders') }}" class="btn btn-outline-secondary btn-sm mt-2">Kembali</a>
</div></div>
@endsection