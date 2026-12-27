<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 2: Inheritance

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}