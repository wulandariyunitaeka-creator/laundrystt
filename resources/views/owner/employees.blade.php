{{-- resources/views/owner/employees.blade.php --}}
@extends('layouts.app')
@section('title', 'Karyawan')
@section('content')
<h4 class="mb-3">Karyawan</h4>
<div class="card shadow-sm mb-3"><div class="card-body">
    <form method="POST" action="{{ route('owner.employees.store') }}" class="row g-2">@csrf
        <div class="col-md-3"><input name="name" class="form-control" placeholder="Nama" required></div>
        <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="col-md-2"><input name="phone" class="form-control" placeholder="No. HP"></div>
        <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
    </form>
</div></div>

<div class="card shadow-sm"><table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Password baru</th><th></th></tr></thead>
    <tbody>
    @foreach($employees as $e)
        <tr>
            <td><input form="upd{{ $e->id }}" name="name" value="{{ $e->name }}" class="form-control form-control-sm"></td>
            <td><input form="upd{{ $e->id }}" type="email" name="email" value="{{ $e->email }}" class="form-control form-control-sm"></td>
            <td><input form="upd{{ $e->id }}" type="password" name="password" class="form-control form-control-sm" placeholder="Kosongkan jika tetap"></td>
            <td class="text-end text-nowrap">
                <form id="upd{{ $e->id }}" method="POST" action="{{ route('owner.employees.update', $e) }}" class="d-inline">
                    @csrf @method('PUT')
                    <button class="btn btn-sm btn-success">Simpan</button>
                </form>
                <form method="POST" action="{{ route('owner.employees.destroy', $e) }}" class="d-inline"
                      onsubmit="return confirm('Hapus karyawan ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table></div>
@endsection