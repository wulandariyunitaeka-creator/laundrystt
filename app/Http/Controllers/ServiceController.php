<?php
// app/Http/Controllers/ServiceController.php
namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('owner.services', ['services' => Service::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));
        return back()->with('success', 'Layanan ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));
        return back()->with('success', 'Layanan diperbarui.');
    }

    public function destroy(Service $service)
    {
        if (OrderItem::where('service_id', $service->id)->exists()) {
            $service->update(['is_active' => false]);
            return back()->with('success', 'Layanan sudah pernah dipakai, jadi hanya dinonaktifkan.');
        }

        $service->delete();
        return back()->with('success', 'Layanan dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'unit' => 'required|in:kg,pcs',
            'price' => 'required|integer|min:0',
            'duration' => 'nullable|string|max:30',
            'description' => 'nullable|string|max:255',
            'badge' => 'nullable|string|max:20',
            'features' => 'nullable|string|max:500',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        return $data;
    }
}