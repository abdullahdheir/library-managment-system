<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Book;
use RuntimeException;

class CsvReader
{
    public static function load(string $path): array
    {
        if (!str_ends_with($path, '.csv')) throw new RuntimeException("The file must be CSV type.");

        if (! file_exists($path)) throw new RuntimeException("The file not found.");

        $books = [];
        if (!file_exists($path) || ($handle = fopen($path, 'r')) === false) {
            return $books;
        }

        // تفويت سطر الـ Header
        fgetcsv($handle);

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) >= 5) {
                $books[] = new Book(
                    (int)$data[0],
                    $data[1],
                    $data[2],
                    (float)$data[3],
                    (int)$data[4]
                );
            }
        }

        fclose($handle);
        return $books;
    }
}
