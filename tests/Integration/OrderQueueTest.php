<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Shop\OrderQueue;

final class OrderQueueTest extends TestCase
{
    public function testAnOrderComesOutOfTheQueue(): void
    {
        $queue = new OrderQueue('localhost', 5672);

        $queue->send('order-1001');

        self::assertSame('order-1001', $queue->take());
        self::assertNull($queue->take());
    }
}
