{{-- resources/views/customers/show.blade.php --}}
@extends('layouts.app')
@section('title', $customer->name)
@section('content')
<h4>{{ $customer->name }}</h4>
<p class="text-muted">{{ $customer->phone }} | {{ $customer->address ?: 'Alamat belum diisi' }}</p>
<div class="card shadow-sm"><table class="table mb-0">
    <thead><tr><th>Nota</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($orders as $o)
        <tr>
            <td><a href="{{ route('orders.show', $o) }}">{{ $o->invoice_no }}</a></td>
            <td>{{ $o->created_at->format('d/m/Y') }}</td>
            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="badge bg-{{ $o->statusColor() }}">{{ $o->status }}</span></td>
        </tr>
    @endforeach
    </tbody>
</table></div>
@endsection