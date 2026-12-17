<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceRulesTest extends TestCase
{
    use RefreshDatabase;

    private function makeInvoice(User $user, InvoiceStatus $status = InvoiceStatus::Sent): Invoice
    {
        $customer = $user->customers()->create(['name' => 'Test Customer']);

        $invoice = $user->invoices()->create([
            'customer_id' => $customer->id,
            'number' => 'INV-0001',
            'issue_date' => today(),
            'due_date' => today()->addDays(14),
        ]);

        // one item worth ₦80,000 (8,000,000 kobo)
        $invoice->items()->create([
            'description' => 'Work',
            'quantity' => 1,
            'unit_price' => 8000000,
        ]);

        $invoice->status = $status;
        $invoice->save();

        return $invoice;
    }

    private function pay(Invoice $invoice, User $user, string $naira)
    {
        return $this->actingAs($user)->post(route('invoices.payments.store', $invoice), [
            'amount' => $naira,
            'paid_at' => today()->toDateString(),
            'method' => 'cash',
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/invoices')->assertRedirect('/login');
    }

    public function test_user_cannot_view_someone_elses_invoice(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $invoice = $this->makeInvoice($owner);

        $this->actingAs($stranger)
            ->get(route('invoices.show', $invoice))
            ->assertForbidden();
    }

    public function test_partial_payment_keeps_invoice_sent(): void
    {
        $user = User::factory()->create();
        $invoice = $this->makeInvoice($user);

        $this->pay($invoice, $user, '30000');

        $invoice->refresh();
        $this->assertSame(InvoiceStatus::Sent, $invoice->status);
        $this->assertEquals(3000000, $invoice->payments()->sum('amount'));
    }

    public function test_full_payment_marks_invoice_paid(): void
    {
        $user = User::factory()->create();
        $invoice = $this->makeInvoice($user);

        $this->pay($invoice, $user, '80000');

        $this->assertSame(InvoiceStatus::Paid, $invoice->refresh()->status);
    }

    public function test_overpayment_is_rejected(): void
    {
        $user = User::factory()->create();
        $invoice = $this->makeInvoice($user);

        $this->pay($invoice, $user, '90000')->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_paid_invoice_cannot_go_back_to_draft(): void
    {
        $user = User::factory()->create();
        $invoice = $this->makeInvoice($user, InvoiceStatus::Paid);

        $this->actingAs($user)
            ->patch(route('invoices.status', $invoice), ['status' => 'draft'])
            ->assertSessionHasErrors('status');

        $this->assertSame(InvoiceStatus::Paid, $invoice->refresh()->status);
    }
}