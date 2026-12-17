<?php

namespace App\Support;

class Money
{
    public static function format(int $amount): string
    {
        return '₦' . number_format($amount / 100, 2);
    }
}
