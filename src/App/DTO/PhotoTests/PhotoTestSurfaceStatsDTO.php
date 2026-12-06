<?php

declare(strict_types=1);

/**
 * Description of PhotoTestSurfaceStatsDTO.php
 *
 * Impressions of one photo A/B test variant on one surface (DEV-19095 plan v3) over the period: menu, popular,
 * search, recommendations, cart, item_page or other. The surfaces of a variant add up to its impressions; their
 * session-days do not (one session can see the item on several surfaces).
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\DTO\PhotoTests;

use Dots\Data\DTO;
use Dotsplatform\AnalyticsApi\Support\ResponseField;

class PhotoTestSurfaceStatsDTO extends DTO
{
    protected string $variantId;

    protected string $surface;

    protected int $impressions;

    protected int $impressionSessions;

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromResponse(array $data): static
    {
        return static::fromArray([
            'variantId' => ResponseField::string($data, 'variantId'),
            'surface' => ResponseField::string($data, 'surface'),
            'impressions' => ResponseField::int($data, 'impressions'),
            'impressionSessions' => ResponseField::int($data, 'impressionSessions'),
        ]);
    }

    /**
     * The livesite photo_test_variants token.
     */
    public function getVariantId(): string
    {
        return $this->variantId;
    }

    /**
     * menu, popular, search, recommendations, cart, item_page or other.
     */
    public function getSurface(): string
    {
        return $this->surface;
    }

    public function getImpressions(): int
    {
        return $this->impressions;
    }

    public function getImpressionSessions(): int
    {
        return $this->impressionSessions;
    }
}
