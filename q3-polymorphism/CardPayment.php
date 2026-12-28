<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q3-polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        return "Card Payment (**** "
            . substr($this->cardNumber, -4) . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
