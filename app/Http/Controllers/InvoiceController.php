<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with(['reservation.guest', 'reservation.room'])
            ->withSum('payments', 'amount')
            ->when($request->q, function ($query, $term) {
                $query->whereHas('reservation', function ($r) use ($term) {
                    $r->where('reference_no', 'like', "%{$term}%")
                      ->orWhereHas('guest', function ($g) use ($term) {
                          $g->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%");
                      });
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['items', 'payments.receiver', 'reservation.guest', 'reservation.room.roomType']);

        return view('invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['items', 'payments', 'reservation.guest', 'reservation.room.roomType']);

        return view('invoices.print', compact('invoice'));
    }

    public function addItem(Request $request, Invoice $invoice)
    {
        $this->ensureEditable($invoice);

        $data = $request->validate([
            'description' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
        ]);

        DB::transaction(function () use ($invoice, $data) {
            $invoice = Invoice::whereKey($invoice->id)->lockForUpdate()->first();
            $invoice->items()->create($data);
            $invoice->recalculate();
        });

        return back()->with('success', 'Charge added.');
    }

    public function removeItem(Invoice $invoice, InvoiceItem $item)
    {
        abort_unless($item->invoice_id === $invoice->id, 404);

        $this->ensureEditable($invoice);

        // The first item is the room charge created at check-in and can't be removed
        if ($invoice->items()->orderBy('id')->value('id') === $item->id) {
            return back()->with('error', 'The room charge cannot be removed.');
        }

        DB::transaction(function () use ($invoice, $item) {
            $item->delete();
            $invoice->recalculate();
        });

        return back()->with('success', 'Charge removed.');
    }

    public function updateDiscount(Request $request, Invoice $invoice)
    {
        $this->ensureEditable($invoice);

        $data = $request->validate([
            'discount' => ['required', 'numeric', 'min:0', 'max:' . (float) $invoice->subtotal],
        ]);

        DB::transaction(function () use ($invoice, $data) {
            $invoice->update(['discount' => $data['discount']]);
            $invoice->recalculate();
        });

        return back()->with('success', 'Discount updated.');
    }

    public function addPayment(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', Rule::in(Invoice::PAYMENT_METHODS)],
        ]);

        DB::transaction(function () use ($invoice, $data, $request) {
            $invoice = Invoice::whereKey($invoice->id)->lockForUpdate()->first();

            if ((float) $data['amount'] > $invoice->balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds the balance of ₱' . number_format($invoice->balance, 2) . '.',
                ]);
            }

            $invoice->payments()->create([
                'amount' => $data['amount'],
                'method' => $data['method'],
                'paid_at' => now(),
                'received_by' => $request->user()->id,
            ]);

            $invoice->recalculate();
        });

        return back()->with('success', 'Payment recorded.');
    }

    private function ensureEditable(Invoice $invoice): void
    {
        if (in_array($invoice->reservation->status, ['checked_out', 'cancelled'], true)) {
            throw ValidationException::withMessages([
                'description' => 'This invoice is closed because the stay is already checked out.',
            ]);
        }
    }
}