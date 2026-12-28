<?php

// Senanu Yao Folikumah
// 22490587
// Question 3: Polymorphism

declare(strict_types=1);
require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        return "Card - **** **** **** " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return 0.025 * $amount;
    }
}