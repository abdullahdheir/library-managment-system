<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\LibraryHelper;

class ReportWriter
{
    public static function write(array $books, string $path): void
    {
        if (($handle = fopen($path, 'w')) === false) {
            return;
        }

        foreach ($books as $book) {
            fputs($handle, $book->summary() . "\n");
        }

        $total = LibraryHelper::totalValue($books);
        $formattedTotal = number_format($total, 2);

        fputs($handle, "Total inventory value: \${$formattedTotal}\n");
        fclose($handle);
    }
}
