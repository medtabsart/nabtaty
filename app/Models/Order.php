<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'total',
        'shipping_address',
        'shipping_city',
        'shipping_phone',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    public const STATUSES = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    /** Annule la commande et remet les quantités en stock. */
    public function cancel(): void
    {
        DB::transaction(function () {
            $order = static::lockForUpdate()->findOrFail($this->id);

            if ($order->status === 'cancelled') {
                return;
            }

            foreach ($order->details as $detail) {
                Product::whereKey($detail->product_id)->increment('stock', $detail->quantity);
            }

            $order->update(['status' => 'cancelled']);
        });

        $this->refresh();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
