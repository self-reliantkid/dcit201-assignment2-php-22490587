<?php

// Senanu Yao Folikumah
// 22490587
// Question 2: Inheritance

declare(strict_types=1);

class Product
{
    public function __construct(protected string $name, protected float $price, private string $sku) {}

    public function getName(): string {
        return $this->name;
    }

    public final function getSku(): string
    {
        return $this->sku;
    }

    public final function getPrice(): float {
        return $this->price;
    }

    public function getSummary(): string {
        return $this->getName() . " (" . $this->getSku() . ") - GHS " . number_format($this->getPrice(), 2);
    }

    public function applyDiscount(float $percent): void {
        $this->price = $this->getPrice() - ($percent/100 * $this->getPrice());
    }
}