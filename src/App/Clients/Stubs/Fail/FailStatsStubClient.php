<?php

declare(strict_types=1);

/**
 * Description of FailStatsStubClient.php
 *
 * Every stats call throws AnalyticsServerException (503).
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\Clients\Stubs\Fail;

use Dotsplatform\AnalyticsApi\Contracts\StatsClient;
use Dotsplatform\AnalyticsApi\DTO\Accounts\AccountListDTO;
use Dotsplatform\AnalyticsApi\DTO\ActiveUsers\ActiveUsersDTO;
use Dotsplatform\AnalyticsApi\DTO\Categories\TopCategoriesDTO;
use Dotsplatform\AnalyticsApi\DTO\Conversion\ConversionDTO;
use Dotsplatform\AnalyticsApi\DTO\Devices\DevicesDTO;
use Dotsplatform\AnalyticsApi\DTO\Events\EventStatsDTO;
use Dotsplatform\AnalyticsApi\DTO\Funnel\FunnelDTO;
use Dotsplatform\AnalyticsApi\DTO\Heatmap\HeatmapDTO;
use Dotsplatform\AnalyticsApi\DTO\HourlyVisits\HourlyVisitsDTO;
use Dotsplatform\AnalyticsApi\DTO\Installs\AppInstallsDTO;
use Dotsplatform\AnalyticsApi\DTO\Items\ItemDailyDTO;
use Dotsplatform\AnalyticsApi\DTO\Items\ItemFunnelDTO;
use Dotsplatform\AnalyticsApi\DTO\Items\TopItemsDTO;
use Dotsplatform\AnalyticsApi\DTO\Overview\AccountOverviewDTO;
use Dotsplatform\AnalyticsApi\DTO\Pages\TopPagesDTO;
use Dotsplatform\AnalyticsApi\DTO\PhotoTests\PhotoTestStatsDTO;
use Dotsplatform\AnalyticsApi\DTO\Platforms\PlatformBreakdownDTO;
use Dotsplatform\AnalyticsApi\DTO\Push\PushStatsDTO;
use Dotsplatform\AnalyticsApi\DTO\QrScans\QrScansDTO;
use Dotsplatform\AnalyticsApi\DTO\Requests\StatsRequestDTO;
use Dotsplatform\AnalyticsApi\DTO\Retention\RetentionDTO;
use Dotsplatform\AnalyticsApi\DTO\Sessions\SessionDurationDTO;
use Dotsplatform\AnalyticsApi\DTO\SidebarMenu\SidebarMenuClicksDTO;
use Dotsplatform\AnalyticsApi\DTO\Sources\SourcesDTO;
use Dotsplatform\AnalyticsApi\Enums\FunnelChannel;
use Dotsplatform\AnalyticsApi\Enums\HeatmapMetric;
use Dotsplatform\AnalyticsApi\Enums\RetentionView;

class FailStatsStubClient implements StatsClient
{
    public function getAccounts(): AccountListDTO
    {
        throw StubFailure::make();
    }

    public function getTopCategories(StatsRequestDTO $request): TopCategoriesDTO
    {
        throw StubFailure::make();
    }

    public function getOverview(StatsRequestDTO $request): AccountOverviewDTO
    {
        throw StubFailure::make();
    }

    public function getActiveUsers(StatsRequestDTO $request): ActiveUsersDTO
    {
        throw StubFailure::make();
    }

    public function getEventStats(StatsRequestDTO $request): EventStatsDTO
    {
        throw StubFailure::make();
    }

    public function getPlatformBreakdown(StatsRequestDTO $request): PlatformBreakdownDTO
    {
        throw StubFailure::make();
    }

    public function getTopItems(StatsRequestDTO $request): TopItemsDTO
    {
        throw StubFailure::make();
    }

    public function getTopPages(StatsRequestDTO $request): TopPagesDTO
    {
        throw StubFailure::make();
    }

    public function getHourlyVisits(StatsRequestDTO $request): HourlyVisitsDTO
    {
        throw StubFailure::make();
    }

    public function getFunnel(StatsRequestDTO $request, FunnelChannel $channel = FunnelChannel::ALL): FunnelDTO
    {
        throw StubFailure::make();
    }

    public function getHeatmap(StatsRequestDTO $request, HeatmapMetric $metric = HeatmapMetric::SESSIONS): HeatmapDTO
    {
        throw StubFailure::make();
    }

    public function getSources(StatsRequestDTO $request): SourcesDTO
    {
        throw StubFailure::make();
    }

    public function getDevices(StatsRequestDTO $request): DevicesDTO
    {
        throw StubFailure::make();
    }

    public function getInstalls(StatsRequestDTO $request): AppInstallsDTO
    {
        throw StubFailure::make();
    }

    public function getPushStats(StatsRequestDTO $request): PushStatsDTO
    {
        throw StubFailure::make();
    }

    public function getQrScans(StatsRequestDTO $request): QrScansDTO
    {
        throw StubFailure::make();
    }

    public function getSidebarMenuClicks(StatsRequestDTO $request): SidebarMenuClicksDTO
    {
        throw StubFailure::make();
    }

    public function getSessionDuration(StatsRequestDTO $request): SessionDurationDTO
    {
        throw StubFailure::make();
    }

    public function getItemFunnel(StatsRequestDTO $request, array $itemIds = []): ItemFunnelDTO
    {
        throw StubFailure::make();
    }

    public function getItemDaily(StatsRequestDTO $request, string $itemId): ItemDailyDTO
    {
        throw StubFailure::make();
    }

    public function getConversion(StatsRequestDTO $request, string $group = ConversionDTO::GROUP_DAY): ConversionDTO
    {
        throw StubFailure::make();
    }

    public function getPhotoTestStats(string $account, string $testId, string $from, string $to): PhotoTestStatsDTO
    {
        throw StubFailure::make();
    }

    public function getRetention(StatsRequestDTO $request, RetentionView $view = RetentionView::REPEAT_BUYERS): RetentionDTO
    {
        throw StubFailure::make();
    }
}
