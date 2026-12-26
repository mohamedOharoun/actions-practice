<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Shop\Order;

final class OrderTest extends TestCase
{
    public function testTotalMultipliesPriceByQuantity(): void
    {
        $order = new Order();
        $order->add(price: 450, quantity: 2);
        $order->add(price: 350, quantity: 1);

        self::assertSame(1250, $order->total());
    }

    public function testNewOrderCostsNothing(): void
    {
        self::assertSame(0, (new Order())->total());
    }
}
