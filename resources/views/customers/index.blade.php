{{-- resources/views/customers/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
<h4 class="mb-3">Pelanggan</h4>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-6"><input name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama atau HP"></div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>
<div class="card shadow-sm"><table class="table table-hover mb-0">
    <thead><tr><th>Nama</th><th>HP</th><th>Alamat</th><th class="text-end">Transaksi</th></tr></thead>
    <tbody>
    @forelse($customers as $c)
        <tr>
            <td><a href="{{ route('customers.show', $c) }}">{{ $c->name }}</a></td>
            <td>{{ $c->phone }}</td><td>{{ $c->address ?: '-' }}</td>
            <td class="text-end">{{ $c->orders_count }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection