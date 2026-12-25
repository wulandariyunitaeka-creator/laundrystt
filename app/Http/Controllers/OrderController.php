<?php
// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = $request->query('q');

        $orders = Order::with('customer')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('invoice_no', 'like', "%{$q}%")
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%"));
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'status' => $status,
            'q' => $q,
        ]);
    }

    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('orders.create', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|integer|exists:services,id',
            'items.*.qty' => 'required|numeric|min:0.1|max:999',
            'discount' => 'nullable|integer|min:0',
            'payment_method' => 'required|in:Cash,QRIS,Transfer',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $phone = Customer::normalizePhone($data['phone']);

        $order = DB::transaction(function () use ($data, $phone, $request) {
            $customer = Customer::firstOrCreate(
                ['phone' => $phone],
                ['name' => $data['name'], 'address' => $data['address'] ?? null]
            );

            $services = Service::where('is_active', true)
                ->whereIn('id', collect($data['items'])->pluck('service_id'))
                ->get()->keyBy('id');

            $subtotal = 0;
            $rows = [];
            foreach ($data['items'] as $item) {
                $svc = $services[$item['service_id']] ?? null;
                abort_if(! $svc, 422, 'Ada layanan yang sudah tidak aktif.');
                $sub = (int) round($svc->price * $item['qty']);
                $subtotal += $sub;
                $rows[] = [
                    'service_id' => $svc->id,
                    'qty' => $item['qty'],
                    'price' => $svc->price,   // harga dari database
                    'subtotal' => $sub,
                ];
            }

            $discount = min((int) ($data['discount'] ?? 0), $subtotal);

            $order = Order::create([
                'invoice_no' => Order::makeInvoiceNo(),
                'customer_id' => $customer->id,
                'user_id' => $request->user()->id,
                'status' => 'Diterima',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $subtotal - $discount,
                'payment_method' => $data['payment_method'],
                'paid_at' => $request->boolean('paid') ? now() : null,
                'due_date' => $data['due_date'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($rows);
            $order->logs()->create(['user_id' => $request->user()->id, 'status' => 'Diterima']);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan ' . $order->invoice_no . ' tersimpan.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'cashier', 'items.service', 'logs.user']);
        return view('orders.show', ['order' => $order, 'statuses' => Order::STATUSES]);
    }

    public function updateStatus(Request $request, Order $order, FonnteService $wa)
    {
        $data = $request->validate(['status' => 'required|in:' . implode(',', Order::STATUSES)]);

        if ($order->status === $data['status']) {
            return back();
        }

        DB::transaction(function () use ($order, $data, $request) {
            $order->update(['status' => $data['status']]);
            $order->logs()->create(['user_id' => $request->user()->id, 'status' => $data['status']]);
        });

        $message = 'Status diubah menjadi ' . $data['status'] . '.';

        // Status Selesai: kirim WhatsApp otomatis (lihat bagian 10)
        if ($data['status'] === 'Selesai') {
            $sent = $wa->sendOrderDone($order->load('customer'));
            $message .= $sent ? ' WhatsApp terkirim ke pelanggan.' : ' WhatsApp gagal dikirim, cek token Fonnte.';
        }

        return back()->with('success', $message);
    }

    public function markPaid(Request $request, Order $order)
    {
        $data = $request->validate(['payment_method' => 'required|in:Cash,QRIS,Transfer']);

        if (! $order->isPaid()) {
            $order->update(['paid_at' => now(), 'payment_method' => $data['payment_method']]);
        }

        return back()->with('success', 'Pesanan ditandai lunas.');
    }
}