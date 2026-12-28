<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q3-polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
