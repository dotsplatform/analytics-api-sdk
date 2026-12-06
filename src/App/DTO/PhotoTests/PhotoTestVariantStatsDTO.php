<?php

declare(strict_types=1);

/**
 * Description of PhotoTestVariantStatsDTO.php
 *
 * One variant of a photo A/B test (DEV-19095) over the period: item card impressions, clicks (item opened) and adds
 * to cart, each with the session-days that had them. The *Sessions values are session-days, not sessions: distinct
 * sessions are counted per Kyiv day and summed over the period, so a session that crosses Kyiv midnight counts twice.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\DTO\PhotoTests;

use Dots\Data\DTO;
use Dotsplatform\AnalyticsApi\Support\ResponseField;

class PhotoTestVariantStatsDTO extends DTO
{
    protected string $variantId;

    protected int $impressions;

    protected int $impressionSessions;

    protected int $clicks;

    protected int $clickSessions;

    protected int $addToCart;

    protected int $addSessions;

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromResponse(array $data): static
    {
        return static::fromArray([
            'variantId' => ResponseField::string($data, 'variantId'),
            'impressions' => ResponseField::int($data, 'impressions'),
            'impressionSessions' => ResponseField::int($data, 'impressionSessions'),
            'clicks' => ResponseField::int($data, 'clicks'),
            'clickSessions' => ResponseField::int($data, 'clickSessions'),
            'addToCart' => ResponseField::int($data, 'addToCart'),
            'addSessions' => ResponseField::int($data, 'addSessions'),
        ]);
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

    /**
     * Session-days that saw at least one card of the test with this variant (distinct sessions per Kyiv day, summed).
     */
    public function getImpressionSessions(): int
    {
        return $this->impressionSessions;
    }

    public function getClicks(): int
    {
        return $this->clicks;
    }

    public function getClickSessions(): int
    {
        return $this->clickSessions;
    }

    public function getAddToCart(): int
    {
        return $this->addToCart;
    }

    public function getAddSessions(): int
    {
        return $this->addSessions;
    }
}
