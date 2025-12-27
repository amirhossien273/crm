<?php

namespace Modules\Invoice\App\Services;

use Illuminate\Support\Facades\DB;
use Modules\Invoice\App\Models\Invoice;
use Modules\Invoice\App\Enums\InvoiceStatus;
use RuntimeException;

class InvoiceCreator
{
    public function createFromSource(
        object $source,
        array $invoiceData = []
    ): Invoice {
        // بررسی اینکه مدل invoiceable هست یا نه
        if (! method_exists($source, 'invoice') && ! method_exists($source, 'invoices')) {
            throw new RuntimeException('Source is not invoiceable.');
        }

        return DB::transaction(function () use ($source, $invoiceData) {

            // اگر HasOne داریم
            if (method_exists($source, 'invoice') && $source->invoices()->exists()) {
                return $source->invoice;
            }

            // اگر MorphMany داریم
            if (method_exists($source, 'invoices') && $source->invoices()->exists()) {
                return $source->invoices()->first();
            }

            // ایجاد فاکتور
            $relation = method_exists($source, 'invoice') ? $source->invoice() : $source->invoices();
            $invoice = $relation->create(array_merge([
                'status' => InvoiceStatus::DRAFT,
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'src_type' => get_class($source),
                'src_id' => $source->id,
                'payment_type'=>$source->payment_type,
            ], $invoiceData));

            $this->syncItemsFromSource($invoice, $source);

            $invoice->recalculateTotals();

            return $invoice;
        });
    }

    protected function syncItemsFromSource(Invoice $invoice, object $source): void
    {


            $invoiceItem = $invoice->items()->create([
                'product_id'   => $source->product->id,
                'product_name' => $source->product->name,
                'unit_price'   => $source->product->price,
                'quantity'     => $source->product->stock,
            ]);

            $invoiceItem->save();
        }

}
