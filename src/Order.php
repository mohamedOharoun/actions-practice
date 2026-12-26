<?php

declare(strict_types=1);

namespace Shop;

// One customer's order. All prices are in cents.
final class Order
{
    private int $total = 0;

    public function add(int $price, int $quantity): void
    {
        $this->total += $price * $quantity;
    }

    public function total(): int
    {
        return $this->total;
    }
}
