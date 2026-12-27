<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return "Card (**** {$last4})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}