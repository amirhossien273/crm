<?php

namespace Modules\Invoice\App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;
use Modules\Invoice\App\Enums\InvoiceStatus;
use RuntimeException;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id',
        'invoice_number',
        'status',
        'issued_at',
        'src_id',
        'src_type',

        'total_items_amount',
        'payable_amount',
        'payment_type',

        'customer_first_name',
        'customer_last_name',
        'customer_mobile',
        'customer_national_code',
        'customer_address',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'status'    => InvoiceStatus::class,
    ];
    const PAYMENT_TYPE = [
        'cash' => 'Cash',
        'card' => 'Card',
        'online' => 'Online',
    ];
    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    protected $allowIssueUpdate = false;

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Business Logic
    |--------------------------------------------------------------------------
    */

    protected function paymentMethod(): Attribute
    {
        return Attribute::make(
            get: fn($value) => self::PAYMENT_TYPE[$value] ?? $value,
        );
    }
    public function recalculateTotals(): void
    {
        $this->total_items_amount = $this->items->sum('subtotal');
//        $this->total_discount     = $this->items->sum('discount_amount');
//        $this->total_tax          = $this->items->sum('tax_amount');
        $this->payable_amount     = $this->items->sum('total');

        $this->save();
    }

    // Invoice model
    public function getCustomerFullNameAttribute(): string
    {
        return trim($this->customer_first_name.' '.$this->customer_last_name);
    }

    public function source(): MorphTo
    {
        return $this->morphTo('src');
    }



    public static function generateInvoiceNumber(): string
    {
        return DB::transaction(function () {

            $year = now()->year;

            $sequence = DB::table('invoice_sequences')
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                DB::table('invoice_sequences')->insert([
                    'year'        => $year,
                    'last_number' => 1,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                $number = 1;
            } else {
                $number = $sequence->last_number + 1;

                DB::table('invoice_sequences')
                    ->where('year', $year)
                    ->update([
                        'last_number' => $number,
                        'updated_at'  => now(),
                    ]);
            }

            return sprintf('INV-%d-%06d', $year, $number);
        });
    }

    public function isDraft(): bool
    {
        return $this->status === InvoiceStatus::DRAFT;
    }

    public function isIssued(): bool
    {
        return $this->status === InvoiceStatus::ISSUED;
    }


    public function isSent(): bool
    {
        return $this->status === InvoiceStatus::SENT;
    }

    public function issue(): void
    {
        if (! $this->isDraft()) {
            throw new RuntimeException('Invoice already issued.');
        }

        $this->allowIssueUpdate = true;

        DB::transaction(function () {
            $this->invoice_number = self::generateInvoiceNumber();
            $this->issued_at = now();
            $this->status = InvoiceStatus::ISSUED;

            $this->saveQuietly();
        });

        $this->allowIssueUpdate = false;
    }

    public function markAsSent(): void
    {
        if ($this->status !== InvoiceStatus::ISSUED) {
            throw new RuntimeException('Only issued invoices can be sent.');
        }

        $this->status = InvoiceStatus::SENT;
        $this->save();
    }

    public function markAsPaid(): void
    {
        if ($this->status !== InvoiceStatus::SENT) {
            throw new RuntimeException('Only sent invoices can be paid.');
        }

        $this->status = InvoiceStatus::PAID;
        $this->save();
    }

    public function cancel(): void
    {
        if ($this->status->isFinal()) {
            throw new RuntimeException('Final invoices cannot be cancelled.');
        }

        $this->status = InvoiceStatus::CANCELLED;
        $this->save();
    }

}
