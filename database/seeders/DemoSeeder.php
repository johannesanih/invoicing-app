<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $adaeze = $user->customers()->create([
            'name' => 'Adaeze Stores',
            'email' => 'adaeze@example.com',
            'phone' => '08012345678',
            'address' => '12 Allen Avenue, Ikeja, Lagos',
        ]);

        $bright = $user->customers()->create([
            'name' => 'Bright Schools',
            'email' => 'accounts@brightschools.example',
            'address' => '5 Aba Road, Port Harcourt',
        ]);

        // 1. Paid invoice
        $paid = $this->invoice($user, $adaeze, 'INV-0001', -30, -16);
        $this->item($paid, 'Website design', 1, 8000000);
        $paid->status = InvoiceStatus::Sent;
        $paid->save();
        $paid->payments()->create([
            'amount' => 8000000, 'paid_at' => today()->subDays(20),
            'method' => 'transfer', 'reference' => 'TRF-1001',
        ]);
        $paid->status = InvoiceStatus::Paid;
        $paid->save();

        // 2. Partly paid invoice
        $partial = $this->invoice($user, $bright, 'INV-0002', -5, 9);
        $this->item($partial, 'Monthly hosting', 2, 1500000);
        $this->item($partial, 'Support hours', 4, 500000);
        $partial->status = InvoiceStatus::Sent;
        $partial->save();
        $partial->payments()->create([
            'amount' => 2000000, 'paid_at' => today()->subDays(2),
            'method' => 'cash',
        ]);

        // 3. Overdue invoice
        $overdue = $this->invoice($user, $adaeze, 'INV-0003', -40, -10);
        $this->item($overdue, 'Logo design', 1, 3500000);
        $overdue->status = InvoiceStatus::Sent;
        $overdue->save();

        // 4. Draft invoice
        $draft = $this->invoice($user, $bright, 'INV-0004', 0, 14);
        $this->item($draft, 'SEO audit', 1, 4500000);
    }

    private function invoice(User $user, $customer, string $number, int $issueOffset, int $dueOffset)
    {
        return $user->invoices()->create([
            'customer_id' => $customer->id,
            'number' => $number,
            'issue_date' => today()->addDays($issueOffset),
            'due_date' => today()->addDays($dueOffset),
        ]);
    }

    private function item($invoice, string $description, int $quantity, int $unitPrice): void
    {
        $invoice->items()->create([
            'description' => $description,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }
}