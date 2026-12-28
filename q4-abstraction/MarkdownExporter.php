<?php

// Senanu Yao Folikumah
// 22490587
// Question 4: Abstraction

declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return "# " . $this->title . "\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow(array_fill(0, count($columns), "---"));
    }

    public function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}