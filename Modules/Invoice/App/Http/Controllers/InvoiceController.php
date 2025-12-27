<?php

namespace Modules\Invoice\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Invoice\App\Enums\InvoiceStatus;
use Modules\Invoice\App\Models\Invoice;
use Modules\Invoice\App\Services\InvoiceCreator;
use Modules\Transaction\App\Models\Transaction;


class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::query()
            ->with('items')
            ->latest()
            ->paginate(15);

        return response()->json($invoices);
    }

    /**
     * Store new invoice
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'issued_at'   => ['nullable', 'date'],
            'items'       => ['required', 'array', 'min:1'],

            'items.*.product_id'     => ['nullable', 'exists:products,id'],
            'items.*.product_name'   => ['required', 'string'],
            'items.*.unit_price'     => ['required', 'numeric', 'min:0'],
            'items.*.quantity'       => ['required', 'integer', 'min:1'],


            'items.*.tax_percent'    => ['nullable', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($data) {

            $invoice = Invoice::create([
                'customer_id' => $data['customer_id'],
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'status' => InvoiceStatus::DRAFT,
                'issued_at' => $data['issued_at'] ?? now(),
            ]);

            foreach ($data['items'] as $itemData) {
                $item = $invoice->items()->create([
                    'product_id'     => $itemData['product_id'] ?? null,
                    'product_name'   => $itemData['product_name'],
                    'unit_price'     => $itemData['unit_price'],
                    'quantity'       => $itemData['quantity'],

                ]);

                $item->calculate();
                $item->save();
            }

            $invoice->load('items');
            $invoice->recalculateTotals();

            return response()->json($invoice->load('items'), 201);
        });
    }

    /**
     * Show invoice
     */
    public function show(Invoice $invoice)
    {
        return response()->json(
            $invoice->load('items')
        );
    }

    /**
     * Update invoice (only if not final)
     */
    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status->isFinal()) {
            abort(422, 'Final invoices cannot be modified.');
        }

        $data = $request->validate([
            'issued_at' => ['nullable', 'date'],
            'items'     => ['sometimes', 'array'],

            'items.*.id'             => ['nullable', 'exists:invoice_items,id'],
            'items.*.product_name'   => ['required', 'string'],
            'items.*.unit_price'     => ['required', 'numeric'],
            'items.*.quantity'       => ['required', 'integer', 'min:1'],

        ]);

        return DB::transaction(function () use ($invoice, $data) {

            if (isset($data['issued_at'])) {
                $invoice->update(['issued_at' => $data['issued_at']]);
            }

            if (isset($data['items'])) {
                $invoice->items()->delete();

                foreach ($data['items'] as $itemData) {
                    $item = $invoice->items()->create($itemData);
                    $item->calculate();
                    $item->save();
                }
            }

            $invoice->load('items');
            $invoice->recalculateTotals();

            return response()->json($invoice->refresh()->load('items'));
        });
    }

    /**
     * Change invoice status
     */
    public function changeStatus(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', InvoiceStatus::values())],
        ]);

        $invoice->update([
            'status' => InvoiceStatus::from($data['status']),
        ]);

        return response()->json($invoice);
    }

    /**
     * Delete invoice (soft or hard based on policy)
     */
    public function destroy(Invoice $invoice)
    {
        if ($invoice->status->isFinal()) {
            abort(422, 'Final invoices cannot be deleted.');
        }

        $invoice->delete();

        return response()->json([
            'message' => 'Invoice deleted successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */


    public function pdf(Invoice $invoice)
    {
        $invoice->load(['items', 'customer']);

        $pdf = Pdf::loadView(
            'invoice::pdf',
            compact('invoice')
        );

        return $pdf->stream(
            "invoice-{$invoice->invoice_number}.pdf"
        );
    }
    public function issue(Transaction $transaction)
    {
        $invoice = $transaction->invoices()->first();

        $invoice->issue();

        $invoice->load(['items']);
        return redirect()
            ->route('invoices.pdf.preview', $invoice)
            ->with('success', 'پیش فاکتور صادر شد');

    }


    public function transactionInvoice(Transaction $transaction, InvoiceCreator $creator)
    {
        if ($transaction->invoices()->exists()) {
            return back()->withErrors('برای این معامله قبلاً فاکتور ثبت شده است.');
        }

        $invoice = $creator->createFromSource($transaction, [
            'customer_id' => $transaction->customer_id,
            'customer_first_name' => $transaction->customer->first_name,
            'customer_last_name'  => $transaction->customer->last_name,
            'customer_mobile'     => $transaction->customer->mobile,
            'customer_address'    => $transaction->customer->address,
        ]);

        return redirect()->route('invoices.show', $invoice);
    }
    protected function makePdf(Invoice $invoice)
    {
        $invoice->load(['items']);

        return Pdf::loadView('invoice::pdf', compact('invoice'));
    }
    public function preview(Invoice $invoice)
    {
        abort_if($invoice->status !== InvoiceStatus::ISSUED, 403);
//        return view('invoice::pdf', compact('invoice'));

        return $this->makePdf($invoice)->stream(
            "invoice-{$invoice->invoice_number}.pdf"
        );
    }
    public function download(Invoice $invoice)
    {
        abort_if($invoice->status !== InvoiceStatus::ISSUED, 403);

        return $this->makePdf($invoice)->download(
            "invoice-{$invoice->invoice_number}.pdf"
        );
    }

}
