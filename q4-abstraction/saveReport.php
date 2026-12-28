<?php

// Senanu Yao Folikumah
// 22490587
// Question 4: Abstraction

declare(strict_types=1);

function saveReport(Exportable $e, array $rows, string $basename): string {
    if (!is_dir("output")) {
        mkdir("output");
    }
    $path = "output/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}