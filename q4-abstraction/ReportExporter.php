<?php

// Senanu Yao Folikumah
// 22490587
// Question 4: Abstraction

declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, private string $date) {}

    public abstract function formatHeader(array $columns): string;
    public abstract function formatRow(array $row): string;

    public function formatFooter(int $count): string {
        return "Number of records: " . $count . " | " . $this->stamp($this->date);
    }

    public final function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(count($rows));
        }

        $output = $this->formatHeader(array_keys($rows[0])) . "\n";
        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }
        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}