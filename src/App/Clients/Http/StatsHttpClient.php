<?php

declare(strict_types=1);

/**
 * Description of StatsHttpClient.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\Clients\Http;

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
use Dotsplatform\AnalyticsApi\Http\AnalyticsHttpTransport;
use InvalidArgumentException;

class StatsHttpClient implements StatsClient
{
    private const string UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

    private const string ACCOUNTS_URL = 'api/v1/accounts';

    private const string CATEGORIES_URL_TEMPLATE = 'api/v1/accounts/%s/categories';

    private const string OVERVIEW_URL_TEMPLATE = 'api/v1/accounts/%s/overview';

    private const string ACTIVE_USERS_URL_TEMPLATE = 'api/v1/accounts/%s/active-users';

    private const string EVENTS_URL_TEMPLATE = 'api/v1/accounts/%s/events';

    private const string PLATFORMS_URL_TEMPLATE = 'api/v1/accounts/%s/platforms';

    private const string ITEMS_URL_TEMPLATE = 'api/v1/accounts/%s/items';

    private const string PAGES_URL_TEMPLATE = 'api/v1/accounts/%s/pages';

    private const string HOURLY_VISITS_URL_TEMPLATE = 'api/v1/accounts/%s/hourly-visits';

    private const string FUNNEL_URL_TEMPLATE = 'api/v1/accounts/%s/funnel';

    private const string HEATMAP_URL_TEMPLATE = 'api/v1/accounts/%s/heatmap';

    private const string SOURCES_URL_TEMPLATE = 'api/v1/accounts/%s/sources';

    private const string DEVICES_URL_TEMPLATE = 'api/v1/accounts/%s/devices';

    private const string RETENTION_URL_TEMPLATE = 'api/v1/accounts/%s/retention';

    private const string INSTALLS_URL_TEMPLATE = 'api/v1/accounts/%s/installs';

    private const string PUSH_URL_TEMPLATE = 'api/v1/accounts/%s/push';

    private const string QR_SCANS_URL_TEMPLATE = 'api/v1/accounts/%s/qr-scans';

    private const string SIDEBAR_MENU_CLICKS_URL_TEMPLATE = 'api/v1/accounts/%s/sidebar-menu-clicks';

    private const string SESSION_DURATION_URL_TEMPLATE = 'api/v1/accounts/%s/session-duration';

    private const string ITEM_FUNNEL_URL_TEMPLATE = 'api/v1/accounts/%s/items/funnel';

    private const string ITEM_DAILY_URL_TEMPLATE = 'api/v1/accounts/%s/items/%s/daily';

    private const string CONVERSION_URL_TEMPLATE = 'api/v1/accounts/%s/conversion';

    private const string PHOTO_TEST_STATS_URL_TEMPLATE = 'api/v1/accounts/%s/photo-tests/%s/stats';

    public function __construct(
        private readonly AnalyticsHttpTransport $transport,
    ) {
    }

    public function getAccounts(): AccountListDTO
    {
        return AccountListDTO::fromResponse($this->transport->getJson(self::ACCOUNTS_URL, []));
    }

    public function getTopCategories(StatsRequestDTO $request): TopCategoriesDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::CATEGORIES_URL_TEMPLATE, $request), $request->toQuery());

        return TopCategoriesDTO::fromResponse($response);
    }

    public function getOverview(StatsRequestDTO $request): AccountOverviewDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::OVERVIEW_URL_TEMPLATE, $request), $request->toQuery());

        return AccountOverviewDTO::fromResponse($response);
    }

    public function getActiveUsers(StatsRequestDTO $request): ActiveUsersDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::ACTIVE_USERS_URL_TEMPLATE, $request), $request->toQuery());

        return ActiveUsersDTO::fromResponse($response);
    }

    public function getEventStats(StatsRequestDTO $request): EventStatsDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::EVENTS_URL_TEMPLATE, $request), $request->toQuery());

        return EventStatsDTO::fromResponse($response);
    }

    public function getPlatformBreakdown(StatsRequestDTO $request): PlatformBreakdownDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::PLATFORMS_URL_TEMPLATE, $request), $request->toPlatformBreakdownQuery());

        return PlatformBreakdownDTO::fromResponse($response);
    }

    public function getTopItems(StatsRequestDTO $request): TopItemsDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::ITEMS_URL_TEMPLATE, $request), $request->toQuery());

        return TopItemsDTO::fromResponse($response);
    }

    public function getTopPages(StatsRequestDTO $request): TopPagesDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::PAGES_URL_TEMPLATE, $request), $request->toQuery());

        return TopPagesDTO::fromResponse($response);
    }

    public function getHourlyVisits(StatsRequestDTO $request): HourlyVisitsDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::HOURLY_VISITS_URL_TEMPLATE, $request), $request->toQuery());

        return HourlyVisitsDTO::fromResponse($response);
    }

    public function getFunnel(StatsRequestDTO $request, FunnelChannel $channel = FunnelChannel::ALL): FunnelDTO
    {
        $query = $request->toQuery();
        $query['channel'] = $channel->value;

        $response = $this->transport->getJson($this->buildPath(self::FUNNEL_URL_TEMPLATE, $request), $query);

        return FunnelDTO::fromResponse($response);
    }

    public function getHeatmap(StatsRequestDTO $request, HeatmapMetric $metric = HeatmapMetric::SESSIONS): HeatmapDTO
    {
        $query = $request->toQuery();
        $query['metric'] = $metric->value;

        $response = $this->transport->getJson($this->buildPath(self::HEATMAP_URL_TEMPLATE, $request), $query);

        return HeatmapDTO::fromResponse($response);
    }

    public function getSources(StatsRequestDTO $request): SourcesDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::SOURCES_URL_TEMPLATE, $request), $request->toQuery());

        return SourcesDTO::fromResponse($response);
    }

    public function getDevices(StatsRequestDTO $request): DevicesDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::DEVICES_URL_TEMPLATE, $request), $request->toQuery());

        return DevicesDTO::fromResponse($response);
    }

    public function getInstalls(StatsRequestDTO $request): AppInstallsDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::INSTALLS_URL_TEMPLATE, $request), $request->toQuery());

        return AppInstallsDTO::fromResponse($response);
    }

    public function getPushStats(StatsRequestDTO $request): PushStatsDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::PUSH_URL_TEMPLATE, $request), $request->toQuery());

        return PushStatsDTO::fromResponse($response);
    }

    public function getQrScans(StatsRequestDTO $request): QrScansDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::QR_SCANS_URL_TEMPLATE, $request), $request->toQuery());

        return QrScansDTO::fromResponse($response);
    }

    public function getSidebarMenuClicks(StatsRequestDTO $request): SidebarMenuClicksDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::SIDEBAR_MENU_CLICKS_URL_TEMPLATE, $request), $request->toQuery());

        return SidebarMenuClicksDTO::fromResponse($response);
    }

    public function getSessionDuration(StatsRequestDTO $request): SessionDurationDTO
    {
        $response = $this->transport->getJson($this->buildPath(self::SESSION_DURATION_URL_TEMPLATE, $request), $request->toQuery());

        return SessionDurationDTO::fromResponse($response);
    }

    public function getItemFunnel(StatsRequestDTO $request, array $itemIds = []): ItemFunnelDTO
    {
        $query = $request->toQuery();
        if ($itemIds !== []) {
            $query['item_ids'] = $this->makeItemIdsQueryValue($itemIds);
        }

        $response = $this->transport->getJson($this->buildPath(self::ITEM_FUNNEL_URL_TEMPLATE, $request), $query);

        return ItemFunnelDTO::fromResponse($response);
    }

    public function getItemDaily(StatsRequestDTO $request, string $itemId): ItemDailyDTO
    {
        $path = $this->transport->buildPath(self::ITEM_DAILY_URL_TEMPLATE, $request->getAccountPathSegment(), $itemId);
        $response = $this->transport->getJson($path, $request->toQuery());

        return ItemDailyDTO::fromResponse($response);
    }

    public function getConversion(StatsRequestDTO $request, string $group = ConversionDTO::GROUP_DAY): ConversionDTO
    {
        $query = $request->toQuery();
        $query['group'] = $group;

        $response = $this->transport->getJson($this->buildPath(self::CONVERSION_URL_TEMPLATE, $request), $query);

        return ConversionDTO::fromResponse($response);
    }

    public function getRetention(StatsRequestDTO $request, RetentionView $view = RetentionView::REPEAT_BUYERS): RetentionDTO
    {
        $query = $request->toQuery();
        $query['view'] = $view->value;

        $response = $this->transport->getJson($this->buildPath(self::RETENTION_URL_TEMPLATE, $request), $query);

        return RetentionDTO::fromResponse($response);
    }

    public function getPhotoTestStats(string $account, string $testId, string $from, string $to): PhotoTestStatsDTO
    {
        if (preg_match(self::UUID_PATTERN, $testId) !== 1) {
            throw new InvalidArgumentException(sprintf('A photo test id must be a uuid (livesite photo test token), "%s" given.', $testId));
        }

        $path = $this->transport->buildPath(self::PHOTO_TEST_STATS_URL_TEMPLATE, strtolower($account), strtolower($testId));
        $response = $this->transport->getJson($path, ['date_from' => $from, 'date_to' => $to]);

        return PhotoTestStatsDTO::fromResponse($response);
    }

    /**
     * The ids joined by commas (lower case, duplicates left out): 100 uuids keep the URL at about 3.7 KB.
     *
     * @param  list<string>  $itemIds
     *
     * @throws InvalidArgumentException
     */
    private function makeItemIdsQueryValue(array $itemIds): string
    {
        $uniqueItemIds = [];
        foreach ($itemIds as $itemId) {
            if (preg_match(self::UUID_PATTERN, $itemId) !== 1) {
                throw new InvalidArgumentException(sprintf('An item id must be a uuid (livesite dish token), "%s" given.', $itemId));
            }

            $uniqueItemIds[strtolower($itemId)] = true;
        }

        if (count($uniqueItemIds) > StatsClient::ITEM_FUNNEL_MAX_ITEM_IDS) {
            throw new InvalidArgumentException(sprintf('getItemFunnel() takes at most %d item ids.', StatsClient::ITEM_FUNNEL_MAX_ITEM_IDS));
        }

        return implode(',', array_keys($uniqueItemIds));
    }

    private function buildPath(string $template, StatsRequestDTO $request): string
    {
        return $this->transport->buildPath($template, $request->getAccountPathSegment());
    }
}
