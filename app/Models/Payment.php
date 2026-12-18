<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['amount', 'paid_at', 'method', 'reference'];

    protected function casts(): array
    {
        return [
            'paid_at' => 'date',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function receiptNumber(): string
    {
        return 'RCT-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function balanceAfter(): int
    {
        $paidUpToHere = $this->invoice->payments()
            ->where('id', '<=', $this->id)
            ->sum('amount');

        return $this->invoice->total() - (int) $paidUpToHere;
    }
}