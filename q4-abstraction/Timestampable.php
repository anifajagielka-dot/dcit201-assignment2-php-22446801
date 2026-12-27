<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}