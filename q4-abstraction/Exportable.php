<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}