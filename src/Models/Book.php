<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Discountable;
use App\Traits\Timestampable;
use Override;
use RuntimeException;

class Book implements Discountable
{
    use Timestampable;

    public function __construct(public readonly int $id, public readonly  string $title, public readonly string $author, public readonly float $price, public int
    $stock = 0)
    {
        $this->initTimestamps();
    }

    public function summary(): string
    {
        return "[$this->id] {$this->title} by {$this->author} — {$this->price}$ ({$this->stock} in stock)";
    }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    public function checkout(): void
    {
        if ($this->isAvailable()) {
            $this->stock -= 1;
        } else {
            throw new RuntimeException('Out of stock');
        }
    }

    #[Override]
    public function applyDiscount(float $pct): float
    {
        return $this->price * (1 - $pct / 100);
    }
}
