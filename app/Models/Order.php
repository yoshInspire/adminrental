<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'name', 'phone', 'email',
        'start_date', 'end_date', 'comment', 'total_amount', 'status',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'total_amount' => 'float',
    ];

    public const STATUSES = [
        'new'       => 'Новый',
        'processing'=> 'В работе',
        'confirmed' => 'Подтверждён',
        'completed' => 'Выполнен',
        'cancelled' => 'Отменён',
    ];

    public const STATUS_COLORS = [
        'new'       => 'blue',
        'processing'=> 'yellow',
        'confirmed' => 'green',
        'completed' => 'gray',
        'cancelled' => 'red',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(substr(uniqid(), -6));
        });
    }
}
