<?php

namespace Modules\Invoice\App\Observers;

use Modules\Invoice\App\Models\InvoiceItem;
use RuntimeException;

class InvoiceItemObserver
{
    public function creating(InvoiceItem $item): void
    {
        if ($item->invoice && $item->invoice->isIssued()) {
            throw new RuntimeException('Invoice is locked. Cannot add items.');
        }
    }

    public function updating(InvoiceItem $item): void
    {
        if ($item->invoice && $item->invoice->isIssued()) {
            throw new RuntimeException('Invoice is locked. Cannot modify items.');
        }
    }

    public function deleting(InvoiceItem $item): void
    {
        if ($item->invoice && $item->invoice->isLocked()) {
            throw new RuntimeException('Invoice is locked. Cannot delete items.');
        }
    }
}
