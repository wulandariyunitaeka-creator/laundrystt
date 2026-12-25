{{-- resources/views/owner/expenses.blade.php --}}
@extends('layouts.app')
@section('title', 'Pengeluaran')
@section('content')
<h4 class="mb-3">Pengeluaran</h4>
<div class="card shadow-sm mb-3"><div class="card-body">
    <form method="POST" action="{{ route('owner.expenses.store') }}" class="row g-2">@csrf
        <div class="col-md-4"><input name="description" class="form-control" placeholder="Contoh: deterjen, listrik, gaji" required></div>
        <div class="col-md-3"><input type="number" min="1" name="amount" class="form-control" placeholder="Jumlah (Rp)" required></div>
        <div class="col-md-3"><input type="date" name="date" value="{{ now()->toDateString() }}" class="form-control" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Simpan</button></div>
    </form>
</div></div>

<form method="GET" class="mb-2"><input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()" class="form-control w-auto"></form>
<div class="card shadow-sm"><table class="table mb-0">
    <thead><tr><th>Tanggal</th><th>Keterangan</th><th class="text-end">Jumlah</th><th></th></tr></thead>
    <tbody>
    @forelse($expenses as $x)
        <tr>
            <td>{{ $x->date->format('d/m/Y') }}</td><td>{{ $x->description }}</td>
            <td class="text-end">Rp {{ number_format($x->amount, 0, ',', '.') }}</td>
            <td class="text-end"><form method="POST" action="{{ route('owner.expenses.destroy', $x) }}"
                onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pengeluaran bulan ini.</td></tr>
    @endforelse
    </tbody>
    <tfoot><tr class="fw-bold"><td colspan="2">Total</td><td class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</td><td></td></tr></tfoot>
</table></div>
@endsection