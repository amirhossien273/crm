<?php

namespace Modules\Invoice\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Invoice\App\Enums\DiscountType;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'product_id',

        // Snapshot
        'product_name',
        'unit_price',
        'quantity',


        // Totals
        'subtotal',
        'total',

    ];

    protected $casts = [
        'unit_price'     => 'decimal:2',
        'subtotal'       => 'decimal:2',
        'total'          => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Business Logic
    |--------------------------------------------------------------------------
    */


}
