<?php
// app/Http/Controllers/CustomerController.php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $customers = Customer::withCount('orders')
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers', 'q'));
    }

    public function show(Customer $customer)
    {
        $orders = $customer->orders()->latest()->get();
        return view('customers.show', compact('customer', 'orders'));
    }

    // Dipanggil JavaScript di form transaksi: cari pelanggan lama lewat HP
    public function search(Request $request)
    {
        $phone = Customer::normalizePhone((string) $request->query('phone'));
        $customer = Customer::withCount('orders')->where('phone', $phone)->first();

        if (! $customer) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'name' => $customer->name,
            'address' => $customer->address,
            'orders' => $customer->orders_count,
        ]);
    }
}