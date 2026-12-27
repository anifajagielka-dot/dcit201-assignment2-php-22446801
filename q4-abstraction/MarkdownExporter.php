<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n\n{$header}\n{$divider}";
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            static fn(mixed $value): string => str_replace('|', '\\|', (string) $value),
            array_values($row)
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}