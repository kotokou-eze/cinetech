<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\WatchlistItem;
use PHPUnit\Framework\TestCase;

final class WatchlistItemTest extends TestCase
{
    public function testIsHighPriorityWhenPriorityIsFourOrFive(): void
    {
        $item = new WatchlistItem();
        $item->setPriority(4);
        $this->assertTrue($item->isHighPriority());

        $item->setPriority(5);
        $this->assertTrue($item->isHighPriority());
    }

    public function testIsNotHighPriorityWhenPriorityIsBelowFour(): void
    {
        $item = new WatchlistItem();
        $item->setPriority(3);
        $this->assertFalse($item->isHighPriority());
    }
}