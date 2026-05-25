<?php

declare(strict_types=1);

namespace App\Models;

class BookCollection
{
    /** @var Book[] */
    private array $books = [];

    public function add(Book $book): void
    {
        $this->books[] = $book;
    }

    public function findById(int $id): ?Book
    {
        foreach ($this->books as $book) {
            if ($book->id == $id) return $book;
        }

        return null;
    }

    public function count(): int
    {
        return count($this->books);
    }

    /** 
     * This method add-ons from me to get all books from the collection
     */
    public function all(): array
    {
        return $this->books;
    }
    
    public function __toString(): string
    {
        return implode("\n", array_map(fn($book) => $book->summary(), $this->books));
    }
}
