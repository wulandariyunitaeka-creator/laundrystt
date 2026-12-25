{{-- resources/views/partials/progress.blade.php --}}
@php $current = array_search($order->status, \App\Models\Order::STATUSES); @endphp
<div class="d-flex justify-content-between text-center my-3">
    @foreach(\App\Models\Order::STATUSES as $i => $s)
        <div class="flex-fill">
            <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center {{ $i <= $current ? 'bg-success text-white' : 'bg-light border text-muted' }}"
                 style="width:36px;height:36px">{{ $i + 1 }}</div>
            <small class="{{ $i === $current ? 'fw-bold' : 'text-muted' }}">{{ $s }}</small>
        </div>
    @endforeach
</div>