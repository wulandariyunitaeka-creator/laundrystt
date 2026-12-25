<?php
// app/Services/FonnteService.php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public function send(string $target, string $message): bool
    {
        $token = config('services.fonnte.token');

        if (! $token) {
            Log::warning('Fonnte: token belum diisi di .env');
            return false;
        }

        try {
            $response = Http::withHeaders(['Authorization' => $token])
                ->timeout(15)
                ->asForm()
                ->post('https://api.fonnte.com/send', [
                    'target' => $target,       // format 08xxx, 62xxx, atau banyak nomor dipisah koma
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            if ($response->successful() && ($response->json('status') === true)) {
                return true;
            }

            Log::warning('Fonnte: pengiriman ditolak', ['response' => $response->body()]);
        } catch (\Throwable $e) {
            Log::error('Fonnte: ' . $e->getMessage());
        }

        return false;
    }

    public function sendOrderDone(Order $order): bool
    {
        $customer = $order->customer;
        $total = number_format($order->total, 0, ',', '.');
        $payment = $order->isPaid() ? 'sudah lunas' : 'belum dibayar';

        $message = "Halo Kak {$customer->name}, cucian dengan nota #{$order->invoice_no} "
            . "sudah selesai dan bisa diambil.\n"
            . "Total Rp {$total} ({$payment}).\n"
            . 'Cek status: ' . route('track', ['nota' => $order->invoice_no]) . "\n"
            . 'Terima kasih!';

        return $this->send($customer->phone, $message);
    }
}