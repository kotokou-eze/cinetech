<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\TestCase;

final class ReviewRatingTest extends TestCase
{
    private function isValidRating(?int $rating): bool
    {
        return $rating !== null && $rating >= 1 && $rating <= 5;
    }

    public function testValidRatingWithinRange(): void
    {
        $this->assertTrue($this->isValidRating(1));
        $this->assertTrue($this->isValidRating(3));
        $this->assertTrue($this->isValidRating(5));
    }

    public function testInvalidRatingOutsideRangeOrNull(): void
    {
        $this->assertFalse($this->isValidRating(0));
        $this->assertFalse($this->isValidRating(6));
        $this->assertFalse($this->isValidRating(-2));
        $this->assertFalse($this->isValidRating(null));
    }
}