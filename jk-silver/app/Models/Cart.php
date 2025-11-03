<?php

namespace App\Models;

use App\Traits\HasUserTracking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use HasUserTracking;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cart_items';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    protected $appends = ['price', 'total'];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function getPriceAttribute()
    {
        return $this->product ? (float) ($this->product->sale_price ?? $this->product->price) : 0.00;
    }

    public function getTotalAttribute()
    {
        return (float) ($this->price * $this->quantity);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
