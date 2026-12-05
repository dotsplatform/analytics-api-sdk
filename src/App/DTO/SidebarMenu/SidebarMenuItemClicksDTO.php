<?php

declare(strict_types=1);

/**
 * Description of SidebarMenuItemClicksDTO.php
 *
 * Taps on one website sidebar menu item (DEV-19085): over the period and on its last day.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\DTO\SidebarMenu;

use Dots\Data\DTO;
use Dotsplatform\AnalyticsApi\Support\ResponseField;

class SidebarMenuItemClicksDTO extends DTO
{
    protected string $itemId;

    protected int $clicks;

    protected int $sessions;

    protected int $lastDayClicks;

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromResponse(array $data): static
    {
        return static::fromArray([
            'itemId' => ResponseField::string($data, 'item_id'),
            'clicks' => ResponseField::int($data, 'clicks'),
            'sessions' => ResponseField::int($data, 'sessions'),
            'lastDayClicks' => ResponseField::int($data, 'last_day_clicks'),
        ]);
    }

    /**
     * The item id of the livesite «Бічне меню» builder; `unknown` collects ids the website would never send.
     */
    public function getItemId(): string
    {
        return $this->itemId;
    }

    public function getClicks(): int
    {
        return $this->clicks;
    }

    public function getSessions(): int
    {
        return $this->sessions;
    }

    /**
     * Taps on date_to, the last day of the period.
     */
    public function getLastDayClicks(): int
    {
        return $this->lastDayClicks;
    }
}
