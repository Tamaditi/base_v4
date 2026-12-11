<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceCalculatorService $calculator) {}

    public function index(): JsonResponse
    {
        $invoices = Invoice::with(['client', 'items'])->latest()->paginate(15);
        return response()->json($invoices);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'currency' => 'required|string|size:3',
            'due_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $totals = $this->calculator->calculateTotals($validated['items']);

        $invoice = DB::transaction(function () use ($validated, $totals) {
            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . now()->format('Y') . '-' . str_pad((string) (Invoice::count() + 1), 5, '0', STR_PAD_LEFT),
                'client_id' => $validated['client_id'],
                'currency' => strtoupper($validated['currency']),
                'status' => 'draft',
                'subtotal' => $totals['subtotal'],
                'tax_total' => $totals['tax_total'],
                'grand_total' => $totals['grand_total'],
                'issue_date' => now()->toDateString(),
                'due_date' => $validated['due_date'],
            ]);

            $invoice->items()->createMany($totals['items']);

            return $invoice->load(['client', 'items']);
        });

        return response()->json($invoice, 201);
    }

    public function show(Invoice $invoice): JsonResponse
    {
        return response()->json($invoice->load(['client', 'items']));
    }
}
