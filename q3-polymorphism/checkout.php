<?php

// Senanu Yao Folikumah
// 22490587
// Question 3: Polymorphism

declare(strict_types=1);

function checkout(PaymentMethod $method, float $amount): string
{
    return "Amount: GHS " . number_format($amount, 2) . " | Method: " . $method->getName() . " | Fee: GHS " . number_format($method->getFee($amount), 2) . " | Total: GHS " . number_format($amount + $method->getFee($amount), 2)  ;
}