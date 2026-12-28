<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q3-polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
