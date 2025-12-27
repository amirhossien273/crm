<?php

namespace Modules\Invoice\App\Observers;

use Modules\Invoice\App\Models\Invoice;
use RuntimeException;

class InvoiceObserver
{
    public function updating(Invoice $invoice): void
    {
        if ($invoice->isIssued() && empty($invoice->allowIssueUpdate)) {
            throw new RuntimeException('Invoice is locked and cannot be modified.');
        }
    }

    public function deleting(Invoice $invoice): void
    {
        if ($invoice->isIssued()) {
            throw new RuntimeException('Invoice is locked and cannot be deleted.');
        }
    }
}
