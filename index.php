<?php

declare(strict_types=1);

use App\Models\Book;
use App\Models\BookCollection;
use App\Services\CsvReader;
use App\Services\ReportWriter;
use App\Helpers\LibraryHelper;

require_once 'vendor/autoload.php';

$bc = new BookCollection();
$bc->add(new Book(1, "Book 1", "Abdullah Book", 600, 1));
$bc->add(new Book(2, "Abdullah", "Ashraf", 500, 2));
$book1 = $bc->findById(1);
$book2 = $bc->findById(2);
// $book1->checkout();
// echo $book1?->summary();
$books = [$book1, $book2];
// echo LibraryHelper::formatTitle("    doune      ");
// print_r(LibraryHelper::sortByPrice($books, 'desc'));
// echo "Total Books Price Value: " . LibraryHelper::totalValue($books);
// echo "\n";

// echo "Search 'book' keyword: " . print_r(LibraryHelper::searchByKeyword($books, "book"));
// echo "\n";

// echo "Search 'abdullah' keyword: " . print_r(LibraryHelper::searchByKeyword($books, "Abdullah"));

$rawBooks = CsvReader::load('data/books.csv');

$collection = new BookCollection();
foreach ($rawBooks as $book) {
    $collection->add($book);
}

$availableBooks = array_filter($collection->all(), fn(Book $b) => $b->isAvailable());

$sortedBooks = LibraryHelper::sortByPrice($availableBooks, 'asc');

ReportWriter::write($sortedBooks, 'data/report.txt');

echo "Report written.\n";
