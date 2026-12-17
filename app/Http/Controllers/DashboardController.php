<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $received = DB::table('payments')
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.user_id', $user->id)
            ->sum('payments.amount');

        $receivedThisMonth = DB::table('payments')
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.user_id', $user->id)
            ->where('payments.paid_at', '>=', now()->startOfMonth()->toDateString())
            ->sum('payments.amount');

        $outstanding = $this->outstanding($user->id);
        $overdueAmount = $this->outstanding($user->id, overdueOnly: true);

        $overdueCount = $user->invoices()
            ->where('status', 'sent')
            ->whereDate('due_date', '<', today())
            ->count();

        $recentInvoices = $user->invoices()
            ->with(['customer', 'items', 'payments'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'received' => (int) $received,
            'receivedThisMonth' => (int) $receivedThisMonth,
            'outstanding' => $outstanding,
            'overdueAmount' => $overdueAmount,
            'overdueCount' => $overdueCount,
            'recentInvoices' => $recentInvoices,
        ]);
    }

    private function outstanding(int $userId, bool $overdueOnly = false): int
    {
        $billed = DB::table('invoice_items')
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.user_id', $userId)
            ->where('invoices.status', 'sent')
            ->when($overdueOnly, fn ($q) => $q->whereDate('invoices.due_date', '<', today()))
            ->sum(DB::raw('invoice_items.quantity * invoice_items.unit_price'));

        $paid = DB::table('payments')
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.user_id', $userId)
            ->where('invoices.status', 'sent')
            ->when($overdueOnly, fn ($q) => $q->whereDate('invoices.due_date', '<', today()))
            ->sum('payments.amount');

        return (int) $billed - (int) $paid;
    }
}