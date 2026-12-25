{{-- resources/views/orders/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('content')
<h4 class="mb-3">Transaksi Baru</h4>
<form method="POST" action="{{ route('orders.store') }}">@csrf
<div class="row g-3">
    <div class="col-lg-5"><div class="card shadow-sm"><div class="card-body">
        <h6>Data Pelanggan</h6>
        <div class="mb-2"><label class="form-label">No. HP</label>
            <input name="phone" id="phone" value="{{ old('phone') }}" class="form-control" placeholder="08123456789" required>
            <small id="phoneHint" class="text-muted"></small></div>
        <div class="mb-2"><label class="form-label">Nama</label>
            <input name="name" id="name" value="{{ old('name') }}" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Alamat</label>
            <input name="address" id="address" value="{{ old('address') }}" class="form-control"></div>
    </div></div></div>

    <div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
        <h6>Layanan</h6>
        <table class="table table-sm align-middle" id="itemsTable">
            <thead><tr><th>Layanan</th><th>Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
            <tbody></tbody>
        </table>
        <button type="button" id="addRow" class="btn btn-outline-primary btn-sm mb-3">+ Tambah layanan</button>
        <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Diskon (Rp)</label>
                <input type="number" min="0" name="discount" id="discount" value="{{ old('discount', 0) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Metode bayar</label>
                <select name="payment_method" class="form-select">
                    @foreach(['Cash','QRIS','Transfer'] as $m)<option>{{ $m }}</option>@endforeach
                </select></div>
            <div class="col-md-6"><label class="form-label">Estimasi selesai</label>
                <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(2)->toDateString()) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Catatan</label>
                <input name="notes" value="{{ old('notes') }}" class="form-control"></div>
        </div>
        <div class="form-check mt-3">
            <input type="checkbox" name="paid" value="1" id="paid" class="form-check-input">
            <label for="paid" class="form-check-label">Sudah dibayar sekarang</label></div>
        <hr>
        <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong id="grandTotal">Rp 0</strong></div>
        <button class="btn btn-primary w-100 mt-3">Simpan dan Buka Nota</button>
    </div></div></div>
</div>
</form>
@endsection

@push('scripts')
<script>
const services = {{ \Illuminate\Support\Js::from($services->map(fn ($s) => ['id' => $s->id, 'name' => $s->name, 'unit' => $s->unit, 'price' => $s->price])) }};
const tbody = document.querySelector('#itemsTable tbody');
const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
let idx = 0;

function addRow() {
    const i = idx++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><select name="items[${i}][service_id]" class="form-select form-select-sm svc" required>
            ${services.map(s => `<option value="${s.id}" data-price="${s.price}">${s.name} (${rp(s.price)}/${s.unit})</option>`).join('')}
        </select></td>
        <td style="width:110px"><input type="number" step="0.1" min="0.1" value="1" name="items[${i}][qty]" class="form-control form-control-sm qty" required></td>
        <td class="text-end sub">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger del">&times;</button></td>`;
    tbody.appendChild(tr);
    recalc();
}

function recalc() {
    let total = 0;
    tbody.querySelectorAll('tr').forEach(tr => {
        const price = Number(tr.querySelector('.svc').selectedOptions[0].dataset.price);
        const sub = price * (parseFloat(tr.querySelector('.qty').value) || 0);
        tr.querySelector('.sub').textContent = rp(sub);
        total += sub;
    });
    const disc = parseInt(document.getElementById('discount').value) || 0;
    document.getElementById('grandTotal').textContent = rp(Math.max(0, total - disc));
}

document.getElementById('addRow').addEventListener('click', addRow);
document.getElementById('discount').addEventListener('input', recalc);
tbody.addEventListener('input', recalc);
tbody.addEventListener('change', recalc);
tbody.addEventListener('click', e => {
    if (e.target.classList.contains('del') && tbody.children.length > 1) {
        e.target.closest('tr').remove();
        recalc();
    }
});

// Cari pelanggan lama lewat nomor HP
document.getElementById('phone').addEventListener('blur', async e => {
    const v = e.target.value.trim();
    const hint = document.getElementById('phoneHint');
    if (!v) return;
    const res = await fetch(`{{ route('customers.search') }}?phone=${encodeURIComponent(v)}`, {headers: {'Accept': 'application/json'}});
    const d = await res.json();
    if (d.found) {
        document.getElementById('name').value = d.name;
        document.getElementById('address').value = d.address || '';
        hint.textContent = `Pelanggan lama (${d.orders} transaksi sebelumnya).`;
    } else {
        hint.textContent = 'Pelanggan baru, isi nama dan alamat.';
    }
});

addRow();
</script>
@endpush