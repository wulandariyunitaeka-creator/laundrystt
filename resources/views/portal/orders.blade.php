{{-- resources/views/portal/orders.blade.php --}}
@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')
<h4 class="mb-3">Pesanan Saya</h4>
<div class="card shadow-sm"><table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Nota</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr>
            <td><a href="{{ route('portal.show', $o) }}">{{ $o->invoice_no }}</a></td>
            <td>{{ $o->created_at->format('d/m/Y') }}</td>
            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="badge bg-{{ $o->statusColor() }}">{{ $o->status }}</span></td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesanan. Pesanan muncul di sini setelah kasir memasukkan nomor HP Anda.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection