<?php

declare(strict_types=1);

/**
 * Description of PhotoTestItemStatsDTO.php
 *
 * One item of a photo A/B test with one variant (DEV-19095) over the period: card impressions, clicks (item opened)
 * and adds to cart.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\DTO\PhotoTests;

use Dots\Data\DTO;
use Dotsplatform\AnalyticsApi\Support\ResponseField;

class PhotoTestItemStatsDTO extends DTO
{
    protected string $itemId;

    protected string $variantId;

    protected int $impressions;

    protected int $clicks;

    protected int $addToCart;

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromResponse(array $data): static
    {
        return static::fromArray([
            'itemId' => ResponseField::string($data, 'itemId'),
            'variantId' => ResponseField::string($data, 'variantId'),
            'impressions' => ResponseField::int($data, 'impressions'),
            'clicks' => ResponseField::int($data, 'clicks'),
            'addToCart' => ResponseField::int($data, 'addToCart'),
        ]);
    }

    /**
     * The livesite dish token.
     */
    public function getItemId(): string
    {
        return $this->itemId;
    }

    /**
     * The livesite photo_test_variants token.
     */
    public function getVariantId(): string
    {
        return $this->variantId;
    }

    public function getImpressions(): int
    {
        return $this->impressions;
    }

    public function getClicks(): int
    {
        return $this->clicks;
    }

    public function getAddToCart(): int
    {
        return $this->addToCart;
    }
}
