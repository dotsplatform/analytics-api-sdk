<?php

declare(strict_types=1);

/**
 * Description of SidebarMenuClicksDTO.php
 *
 * GET sidebar-menu-clicks: taps on the website sidebar menu items of the period (DEV-19085), per item, most tapped
 * first. Items without taps are not listed.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\DTO\SidebarMenu;

use Dots\Data\DTO;
use Dotsplatform\AnalyticsApi\DTO\Common\StatsFiltersDTO;
use Dotsplatform\AnalyticsApi\Support\ResponseField;

class SidebarMenuClicksDTO extends DTO
{
    protected StatsFiltersDTO $filters;

    /** @var list<SidebarMenuItemClicksDTO> */
    protected array $items = [];

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromResponse(array $data): static
    {
        $items = [];
        foreach (ResponseField::listOfObjects($data, 'items') as $item) {
            $items[] = SidebarMenuItemClicksDTO::fromResponse($item);
        }

        return static::fromArray([
            'filters' => StatsFiltersDTO::fromResponse(ResponseField::object($data, 'filters')),
            'items' => $items,
        ]);
    }

    public function getFilters(): StatsFiltersDTO
    {
        return $this->filters;
    }

    /**
     * @return list<SidebarMenuItemClicksDTO>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }
}
