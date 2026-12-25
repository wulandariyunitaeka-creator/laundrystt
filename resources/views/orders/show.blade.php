{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Nota ' . $order->invoice_no)
@section('content')
<div class="row g-3">
    <div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
        <div class="text-center mb-3">
            <h5 class="mb-0">{{ config('app.name') }}</h5>
            <small class="text-muted">Nota {{ $order->invoice_no }}</small>
        </div>
        <table class="table table-sm table-borderless mb-2">
            <tr><td>Tanggal</td><td>{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
            <tr><td>Pelanggan</td><td>{{ $order->customer->name }} ({{ $order->customer->phone }})</td></tr>
            <tr><td>Kasir</td><td>{{ $order->cashier->name }}</td></tr>
            @if($order->due_date)<tr><td>Estimasi selesai</td><td>{{ $order->due_date->format('d/m/Y') }}</td></tr>@endif
        </table>
        <table class="table table-sm">
            <thead><tr><th>Layanan</th><th class="text-end">Jumlah</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            @foreach($order->items as $it)
                <tr>
                    <td>{{ $it->service->name }}</td>
                    <td class="text-end">{{ rtrim(rtrim($it->qty, '0'), '.') }} {{ $it->service->unit }}</td>
                    <td class="text-end">{{ number_format($it->price, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($it->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
                <tr><td colspan="3" class="text-end">Diskon</td><td class="text-end">- {{ number_format($order->discount, 0, ',', '.') }}</td></tr>
                <tr class="fw-bold"><td colspan="3" class="text-end">TOTAL</td><td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
            </tfoot>
        </table>
        <p class="mb-1">Pembayaran: <strong>{{ $order->isPaid() ? 'LUNAS (' . $order->payment_method . ')' : 'BELUM LUNAS' }}</strong></p>
        @if($order->notes)<p class="mb-1">Catatan: {{ $order->notes }}</p>@endif
        <p class="small text-muted mb-0">Cek status: {{ route('track', ['nota' => $order->invoice_no]) }}</p>
    </div></div></div>

    <div class="col-lg-5 d-print-none">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <h6>Status: <span class="badge bg-{{ $order->statusColor() }}">{{ $order->status }}</span></h6>
            <form method="POST" action="{{ route('orders.status', $order) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select">
                    @foreach($statuses as $s)<option @selected($order->status === $s)>{{ $s }}</option>@endforeach
                </select>
                <button class="btn btn-primary">Ubah</button>
            </form>
            <small class="text-muted">Saat diubah ke Selesai, WhatsApp dikirim otomatis.</small>

            @unless($order->isPaid())
            <hr>
            <form method="POST" action="{{ route('orders.pay', $order) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="payment_method" class="form-select">
                    @foreach(['Cash','QRIS','Transfer'] as $m)<option>{{ $m }}</option>@endforeach
                </select>
                <button class="btn btn-success">Tandai Lunas</button>
            </form>
            @endunless
            <button class="btn btn-outline-secondary w-100 mt-3" onclick="window.print()">Cetak Nota</button>
        </div></div>

        <div class="card shadow-sm"><div class="card-body">
            <h6>Riwayat status</h6>
            <ul class="list-unstyled mb-0 small">
            @foreach($order->logs as $log)
                <li>{{ $log->created_at->format('d/m H:i') }} - <strong>{{ $log->status }}</strong> oleh {{ $log->user?->name ?? '-' }}</li>
            @endforeach
            </ul>
        </div></div>
    </div>
</div>
@endsection