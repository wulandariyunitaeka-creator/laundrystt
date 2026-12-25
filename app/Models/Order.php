<?php
// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'];

    protected $fillable = [
        'invoice_no', 'customer_id', 'user_id', 'status', 'subtotal', 'discount',
        'total', 'payment_method', 'paid_at', 'due_date', 'notes',
    ];
    protected $casts = ['paid_at' => 'datetime', 'due_date' => 'date'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function cashier() { return $this->belongsTo(User::class, 'user_id'); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function logs() { return $this->hasMany(OrderLog::class)->latest(); }

        public function statusColor(): string
    {
        return match ($this->status) {
            'Diterima' => 'secondary',
            'Dicuci' => 'info',
            'Disetrika' => 'warning',
            'Selesai' => 'success',
            'Diambil' => 'dark',
            default => 'light',
        };
    }

    public function isPaid(): bool { return $this->paid_at !== null; }

    public function isLate(): bool
    {
        return $this->due_date
            && $this->due_date->lt(today())
            && ! in_array($this->status, ['Selesai', 'Diambil'], true);
    }

    public static function makeInvoiceNo(): string
    {
        $n = static::whereDate('created_at', today())->count() + 1;
        return 'INV' . now()->format('ymd') . str_pad($n, 3, '0', STR_PAD_LEFT);
    }
}