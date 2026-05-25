# Library Management System

A practical PHP library management system demonstrating OOP principles, traits, namespaces, autoloading, arrays, strings, and file I/O — no database required.

## Project Overview

This project is a 1-hour exercise that showcases modern PHP development practices including:
- Object-Oriented Programming (OOP)
- Interfaces and Contracts
- Traits for code reuse
- PSR-4 autoloading
- CSV file handling
- Array manipulation and helper functions

## Features

- **Book Management**: Create, store, and manage book objects with properties like ID, title, author, price, and stock
- **Collection Handling**: Manage collections of books with add, find by ID, and retrieval operations
- **CSV Data Import**: Load book data from CSV files with validation
- **Report Generation**: Generate formatted text reports of available books sorted by price
- **Helper Functions**: Format titles, filter by author, sort by price, calculate total value, and search by keyword
- **Discount System**: Apply percentage discounts to book prices via the `Discountable` interface
- **Timestamp Tracking**: Automatically track creation timestamps using the `Timestampable` trait

## Project Structure

```
.
├── composer.json          # Composer configuration and autoloading
├── index.php              # Main entry point / demo script
├── data/
│   ├── books.csv         # Sample book data (CSV format)
│   └── report.txt        # Generated report output
└── src/
    ├── Contracts/
    │   └── Discountable.php      # Interface for discountable items
    ├── Helpers/
    │   └── LibraryHelper.php     # Static helper functions
    ├── Models/
    │   ├── Book.php              # Book model class
    │   └── BookCollection.php    # Book collection class
    ├── Services/
    │   ├── CsvReader.php         # CSV file reader service
    │   └── ReportWriter.php      # Report writer service
    └── Traits/
        └── Timestampable.php     # Timestamp tracking trait
```

## Requirements

- PHP 8.4 or higher
- Composer

## Installation

1. Clone or download the project
2. Install dependencies:
```bash
composer install
```

## Usage

Run the main script to generate a report from the CSV data:

```bash
php index.php
```

This will:
1. Load books from `data/books.csv`
2. Filter for available books (stock > 0)
3. Sort available books by price (ascending)
4. Generate a report in `data/report.txt`
5. Display "Report written." confirmation

## Data Format

### CSV Format (books.csv)

The CSV file should have the following header and structure:

```csv
id,title,author,price,stock
1,Dune,Frank Herbert,18.99,3
2,1984,George Orwell,12.50,3
```

### Report Format (report.txt)

The generated report includes:
- Book details: [ID] Title by Author — Price$ (Stock in stock)
- Total inventory value at the end

Example output:
```
[2] 1984 by George Orwell — 12.5$ (3 in stock)
[1] Dune by Frank Herbert — 18.99$ (3 in stock)
Total inventory value: $94.47
```

## Key Components

### Models

- **Book**: Represents a book with ID, title, author, price, and stock. Implements `Discountable` interface and uses `Timestampable` trait.
- **BookCollection**: Manages a collection of books with methods to add, find by ID, count, and retrieve all books.

### Services

- **CsvReader**: Loads and parses CSV files into Book objects with validation.
- **ReportWriter**: Writes formatted book reports to text files, including total inventory value.

### Helpers

- **LibraryHelper**: Static utility functions for:
  - `formatTitle()`: Clean and format book titles
  - `filterByAuthor()`: Filter books by author name
  - `sortByPrice()`: Sort books by price (asc/desc)
  - `totalValue()`: Calculate total inventory value
  - `searchByKeyword()`: Search books by title or author keyword

### Contracts

- **Discountable**: Interface defining the `applyDiscount(float $pct): float` method.

### Traits

- **Timestampable**: Adds timestamp tracking functionality with automatic initialization.

## Example Code

```php
use App\Models\Book;
use App\Models\BookCollection;
use App\Helpers\LibraryHelper;

// Create a book
$book = new Book(1, "Dune", "Frank Herbert", 18.99, 3);

// Check availability
if ($book->isAvailable()) {
    echo $book->summary(); // [1] Dune by Frank Herbert — 18.99$ (3 in stock)
}

// Apply discount
$discountedPrice = $book->applyDiscount(10); // 10% off

// Use collection
$collection = new BookCollection();
$collection->add($book);
$found = $collection->findById(1);

// Use helpers
$books = [$book];
$sorted = LibraryHelper::sortByPrice($books, 'asc');
$total = LibraryHelper::totalValue($books);
```

## Author

**Abdullah Dheir**
- Email: abdullah.dheir@gmail.com

## License

This is a class assignment project for educational purposes.
