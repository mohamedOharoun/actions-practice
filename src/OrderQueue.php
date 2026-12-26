<?php

declare(strict_types=1);

namespace Shop;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

// Puts order numbers into a RabbitMQ queue, and takes them out again.
final class OrderQueue
{
    private const string QUEUE = 'orders';

    private AMQPChannel $channel;

    public function __construct(string $host, int $port)
    {
        // "guest" is the user that a new RabbitMQ creates by itself.
        $connection = new AMQPStreamConnection($host, $port, 'guest', 'guest');
        $this->channel = $connection->channel();
        $this->channel->queue_declare(self::QUEUE, durable: true, auto_delete: false);
    }

    public function send(string $orderNumber): void
    {
        $this->channel->basic_publish(new AMQPMessage($orderNumber), routing_key: self::QUEUE);
    }

    // Returns the oldest order number, or null if the queue is empty.
    public function take(): ?string
    {
        return $this->channel->basic_get(self::QUEUE, no_ack: true)?->getBody();
    }
}
