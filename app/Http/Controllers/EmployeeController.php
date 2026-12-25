<?php
// app/Http/Controllers/EmployeeController.php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('owner.employees', ['employees' => User::where('role', 'karyawan')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:6',
        ]);

        $data['phone'] = $data['phone'] ? Customer::normalizePhone($data['phone']) : null;
        User::create($data + ['role' => 'karyawan']);

        return back()->with('success', 'Karyawan ditambahkan.');
    }

    public function update(Request $request, User $employee)
    {
        abort_unless($employee->isKaryawan(), 404);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'password' => 'nullable|min:6',
        ]);

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diubah
        }
        $employee->update($data);

        return back()->with('success', 'Data karyawan diperbarui.');
    }

    public function destroy(User $employee)
    {
        abort_unless($employee->isKaryawan(), 404);

        if (Order::where('user_id', $employee->id)->exists()) {
            return back()->with('error', 'Karyawan ini punya riwayat transaksi, tidak bisa dihapus.');
        }

        $employee->delete();
        return back()->with('success', 'Karyawan dihapus.');
    }
}