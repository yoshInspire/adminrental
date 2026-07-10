<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrice extends Model
{
    protected $fillable = ['product_id', 'period', 'period_label', 'price'];

    protected $casts = ['price' => 'float'];

    public const PERIODS = [
        'shift'    => '1 смена',
        'day'      => '1 день',
        'days_2_3' => '2–3 дня',
        'week'     => '1 неделя',
        'month'    => '1 месяц',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
