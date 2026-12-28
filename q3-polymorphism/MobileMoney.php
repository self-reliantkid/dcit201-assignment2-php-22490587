<?php

// Senanu Yao Folikumah
// 22490587
// Question 3: Polymorphism

declare(strict_types=1);
require_once "Network.php";
require_once "PaymentMethod.php";

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone) {
        if (!preg_match('/^[0-9]{10}$/', $phone) || !str_starts_with($phone, "0")) {
            throw new InvalidArgumentException("Phone number is invalid");
        }
    }

    public function getName(): string {
        return $this->network->value . ": " . $this->phone;
    }

    public function getFee(float $amount): float
    {
        return 0.01 * $amount;
    }
}