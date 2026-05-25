<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Book;

class LibraryHelper
{
    public static function formatTitle(string $title): string
    {
        $cleaned = preg_replace('/\s+/', ' ', trim($title));
        return ucwords(strtolower($cleaned));
    }

    public static function filterByAuthor(array $books, string $author): array
    {
        $target = strtolower($author);
        $filtered = array_filter($books, fn(Book $b) => strtolower($b->author) === $target);
        return array_values($filtered);
    }

    public static function sortByPrice(array $books, string $dir = 'asc'): array
    {
        usort($books, function (Book $a, Book $b) use ($dir) {
            return $dir === 'desc' ? $b->price <=> $a->price : $a->price <=> $b->price;
        });
        return $books;
    }

    public static function totalValue(array $books): float
    {
        return array_reduce($books, fn(float $carry, Book $b) => $carry + ($b->price * $b->stock), 0.0);
    }

    public static function searchByKeyword(array $books, string $kw): array
    {
        $keyword = strtolower($kw);
        return array_values(array_filter($books, function (Book $b) use ($keyword) {
            return str_contains(strtolower($b->title), $keyword) ||
                str_contains(strtolower($b->author), $keyword);
        }));
    }
}
