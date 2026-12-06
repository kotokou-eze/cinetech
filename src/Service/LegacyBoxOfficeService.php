<?php

declare(strict_types=1);

namespace App\Service;

final class LegacyBoxOfficeService
{
    public function formatBadge(?string $tag): string
    {
        $clean = $tag !== null ? trim($tag) : '';

        return $clean !== '' ? strtoupper($clean) : '[STANDARD]';
    }

    /**
     * @param array<int, int|float|null> $ratings
     */
    public function calculateAverageRating(array $ratings): float
    {
        $valid = [];
        foreach ($ratings as $rating) {
            if ($rating !== null) {
                $valid[] = (float) $rating;
            }
        }

        if ($valid === []) {
            return 0.0;
        }

        return round(array_sum($valid) / count($valid), 1);
    }

    public function calculateTicketPrice(float $basePrice, int $age, bool $isSubscriber): float
    {
        $price = $basePrice;

        if ($age < 18 || $age >= 65) {
            $price *= 0.75;
        }

        if ($isSubscriber) {
            $price *= 0.80;
        }

        return round($price, 2);
    }
}