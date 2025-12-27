<?php

namespace Modules\Invoice\App\Enums;

enum InvoiceStatus: string
{
    case DRAFT     = 'draft';
    case ISSUED    = 'issued';
    case SENT      = 'sent';
    case PAID      = 'paid';
    case CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | Labels (for UI)
    |--------------------------------------------------------------------------
    */

    public function label(): string
    {
        return match ($this) {
            self::DRAFT     => 'Draft',
            self::ISSUED    => 'Issued',
            self::SENT      => 'Sent to Customer',
            self::PAID      => 'Paid',
            self::CANCELLED => 'Cancelled',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isFinal(): bool
    {
        return in_array($this, [
            self::PAID,
            self::CANCELLED,
        ], true);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}
