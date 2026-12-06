<?php

declare(strict_types=1);

/**
 * Description of PhotoTestStatsDTO.php
 *
 * GET photo-tests/{test}/stats (DEV-19095): one photo A/B test over a period — impressions, clicks and adds to cart
 * with their session-days per variant, the same events per item and variant, and impressions per variant and surface
 * (plan v3). Variants, items and surfaces without events in the period are not listed. Orders are not here: livesite counts them from order_photo_test_assignments.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\DTO\PhotoTests;

use Dots\Data\DTO;
use Dotsplatform\AnalyticsApi\Support\ResponseField;

class PhotoTestStatsDTO extends DTO
{
    /** @var list<PhotoTestVariantStatsDTO> */
    protected array $variants = [];

    /** @var list<PhotoTestItemStatsDTO> */
    protected array $items = [];

    /** @var list<PhotoTestSurfaceStatsDTO> */
    protected array $surfaces = [];

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromResponse(array $data): static
    {
        $variants = [];
        foreach (ResponseField::listOfObjects($data, 'variants') as $variant) {
            $variants[] = PhotoTestVariantStatsDTO::fromResponse($variant);
        }

        $items = [];
        foreach (ResponseField::listOfObjects($data, 'items') as $item) {
            $items[] = PhotoTestItemStatsDTO::fromResponse($item);
        }

        $surfaces = [];
        foreach (ResponseField::listOfObjects($data, 'surfaces') as $surface) {
            $surfaces[] = PhotoTestSurfaceStatsDTO::fromResponse($surface);
        }

        return static::fromArray([
            'variants' => $variants,
            'items' => $items,
            'surfaces' => $surfaces,
        ]);
    }

    /**
     * @return list<PhotoTestVariantStatsDTO>
     */
    public function getVariants(): array
    {
        return $this->variants;
    }

    /**
     * @return list<PhotoTestItemStatsDTO>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @return list<PhotoTestSurfaceStatsDTO>
     */
    public function getSurfaces(): array
    {
        return $this->surfaces;
    }

    /**
     * The variant with this id (livesite photo_test_variants token), or null when it had no events in the period.
     */
    public function findVariant(string $variantId): ?PhotoTestVariantStatsDTO
    {
        foreach ($this->variants as $variant) {
            if ($variant->getVariantId() === strtolower($variantId)) {
                return $variant;
            }
        }

        return null;
    }

    public function isEmpty(): bool
    {
        return $this->variants === [];
    }
}
