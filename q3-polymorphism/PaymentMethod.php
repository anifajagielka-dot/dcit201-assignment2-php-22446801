<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}