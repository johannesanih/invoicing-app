<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

use App\Enums\InvoiceStatus;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = $request->user()
            ->invoices()
            ->with(['customer', 'items'])
            ->latest()
            ->get();

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $customers = $request->user()->customers()->orderBy('name')->get();

        return view('invoices.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_id' => [
                'required',
                Rule::exists('customers', 'id')->where('user_id', $user->id),
            ],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = DB::transaction(function () use ($user, $validated) {
            $number = 'INV-' . str_pad($user->invoices()->count() + 1, 4, '0', STR_PAD_LEFT);

            $invoice = $user->invoices()->create([
                'customer_id' => $validated['customer_id'],
                'number' => $number,
                'issue_date' => $validated['issue_date'],
                'due_date' => $validated['due_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $invoice->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => (int) round($item['unit_price'] * 100),
                ]);
            }

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice);
    }

    public function show(Invoice $invoice)
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['customer', 'items', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        Gate::authorize('update', $invoice);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(InvoiceStatus::class)],
        ]);

        $next = InvoiceStatus::from($validated['status']);

        if ($next === InvoiceStatus::Void && $invoice->payments()->exists()) {
            return back()->withErrors([
                'status' => "An invoice with payments can't be voided.",
            ]);
        }

        if (! $invoice->status->canBecome($next)) {
            return back()->withErrors([
                'status' => "An invoice can't go from {$invoice->status->label()} to {$next->label()}.",
            ]);
        }

        $invoice->status = $next;
        $invoice->save();

        return back();
    }
}