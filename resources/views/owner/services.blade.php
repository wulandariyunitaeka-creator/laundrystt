{{-- resources/views/owner/services.blade.php --}}
@extends('layouts.app')
@section('title', 'Layanan dan Harga')
@section('content')
<h4 class="mb-3">Layanan dan Harga</h4>
<div class="card shadow-sm mb-3"><div class="card-body">
    <form method="POST" action="{{ route('owner.services.store') }}" class="row g-2">@csrf
        <div class="col-md-3"><input name="name" class="form-control" placeholder="Nama layanan" required></div>
        <div class="col-md-1"><select name="unit" class="form-select"><option>kg</option><option>pcs</option></select></div>
        <div class="col-md-2"><input type="number" min="0" name="price" class="form-control" placeholder="Harga (Rp)" required></div>
        <div class="col-md-2"><input name="duration" class="form-control" placeholder="Durasi, mis. 2 hari"></div>
        <div class="col-md-4"><input name="description" class="form-control" placeholder="Keterangan singkat untuk beranda"></div>
        <div class="col-md-3"><input name="badge" class="form-control" placeholder="Label kartu (opsional)"></div>
        <div class="col-md-9"><textarea name="features" rows="2" class="form-control" placeholder="Keunggulan, satu per baris"></textarea></div>
        <div class="col-12"><button class="btn btn-primary">Tambah layanan</button></div>
    </form>
</div></div>

<div class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Satuan</th><th>Harga (Rp)</th><th>Durasi</th><th>Keterangan</th><th>Aktif</th><th></th></tr></thead>
    <tbody>
    @foreach($services as $s)
        <tr class="border-bottom-0">
            {{-- Input memakai atribut form="..." agar tidak perlu menaruh <form> langsung di dalam <tr> --}}
            <td><input form="upd{{ $s->id }}" name="name" value="{{ $s->name }}" class="form-control form-control-sm"></td>
            <td style="width:90px"><select form="upd{{ $s->id }}" name="unit" class="form-select form-select-sm">
                @foreach(['kg','pcs'] as $u)<option @selected($s->unit === $u)>{{ $u }}</option>@endforeach</select></td>
            <td style="width:130px"><input form="upd{{ $s->id }}" type="number" min="0" name="price" value="{{ $s->price }}" class="form-control form-control-sm"></td>
            <td style="width:130px"><input form="upd{{ $s->id }}" name="duration" value="{{ $s->duration }}" class="form-control form-control-sm"></td>
            <td><input form="upd{{ $s->id }}" name="description" value="{{ $s->description }}" class="form-control form-control-sm"></td>
            <td><input form="upd{{ $s->id }}" type="hidden" name="is_active" value="0">
                <input form="upd{{ $s->id }}" type="checkbox" name="is_active" value="1" @checked($s->is_active)></td>
            <td class="text-end text-nowrap">
                <form id="upd{{ $s->id }}" method="POST" action="{{ route('owner.services.update', $s) }}" class="d-inline">
                    @csrf @method('PUT')
                    <button class="btn btn-sm btn-success">Simpan</button>
                </form>
                <form method="POST" action="{{ route('owner.services.destroy', $s) }}" class="d-inline"
                      onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <tr>
            <td colspan="7" class="bg-light"><div class="row g-2">
                <div class="col-md-3"><input form="upd{{ $s->id }}" name="badge" value="{{ $s->badge }}" class="form-control form-control-sm" placeholder="Label kartu, mis. Terlaris"></div>
                <div class="col-md-9"><textarea form="upd{{ $s->id }}" name="features" rows="2" class="form-control form-control-sm" placeholder="Keunggulan, satu per baris (3 baris cukup)">{{ $s->features }}</textarea></div>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table></div></div>
@endsection