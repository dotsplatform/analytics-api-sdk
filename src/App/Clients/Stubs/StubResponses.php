<?php

declare(strict_types=1);

/**
 * Description of StubResponses.php
 *
 * Sample Read API responses in the exact JSON shape the analytics service answers with (the Stats actions), used by
 * SuccessStatsStubClient and the SDK tests. The "filters" object echoes the request; a request without dates gets
 * the stub period. Daily series have one row per day of that period and hours always 24 rows, like the service.
 * The numbers are samples: the totals are not the sum of the rows.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\AnalyticsApi\Clients\Stubs;

use DateTimeImmutable;
use Dotsplatform\AnalyticsApi\DTO\Requests\StatsRequestDTO;
use Dotsplatform\AnalyticsApi\Enums\FunnelChannel;
use Dotsplatform\AnalyticsApi\Enums\HeatmapMetric;
use Dotsplatform\AnalyticsApi\Enums\RetentionView;

final class StubResponses
{
    public const string ACCOUNT_TOKEN = '01890f3e-1b2c-7abc-9def-000000000291';

    public const string DATE_FROM = '2026-11-02';

    public const string DATE_TO = '2026-11-08';

    public const string DEFAULT_DIMENSION = 'os';

    public const int DEFAULT_LIMIT = 50;

    public const string PHOTO_TEST_ID = '0193a1b2-0000-7000-8000-0000000000a1';

    public const string PHOTO_VARIANT_A = '0193a1b2-0000-7000-8000-00000000000a';

    public const string PHOTO_VARIANT_B = '0193a1b2-0000-7000-8000-00000000000b';

    public const string PHOTO_TEST_ITEM_1 = '0193a1b2-0000-7000-8000-000000000101';

    public const string PHOTO_TEST_ITEM_2 = '0193a1b2-0000-7000-8000-000000000102';

    private const int HOURS_IN_DAY = 24;

    private const int DAYS_IN_WEEK = 7;

    private const int MAX_DAYS = 366;

    /**
     * @return array<string, mixed>
     */
    public static function overview(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'totals' => self::counters(180, 40, 120, 60, 12, 6, 7, 21),
            'platforms' => [
                ['platform' => 'ios'] + self::counters(30, 5, 0, 20, 4, 3, 4, 3),
                ['platform' => 'web'] + self::counters(150, 35, 120, 40, 8, 3, 3, 18),
            ],
            'daily' => self::overviewDaily($request),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function activeUsers(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'daily' => self::activeUsersDaily($request),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function eventStats(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'events' => [
                ['event' => '$pageview', 'events' => 30, 'device_days' => 9],
                ['event' => 'add_to_cart', 'events' => 4, 'device_days' => 2],
            ],
        ];
    }

    /**
     * The second row has no value: devices that did not report the dimension.
     *
     * @return array<string, mixed>
     */
    public static function platformBreakdown(StatsRequestDTO $request): array
    {
        $dimension = self::DEFAULT_DIMENSION;
        if ($request->getDimension() !== null) {
            $dimension = $request->getDimension()->value;
        }

        return [
            'filters' => self::filters($request),
            'dimension' => $dimension,
            'rows' => [
                ['value' => 'sample-1', 'events' => 10, 'device_days' => 4],
                ['value' => null, 'events' => 5, 'device_days' => 1],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function topItems(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'items' => [
                ['item_id' => '0190a1b2-0000-7000-8000-000000000001', 'name' => 'Margherita', 'category' => 'Pizza', 'views' => 100, 'add_to_cart' => 25, 'device_days' => 50, 'add_to_cart_rate' => 0.25],
                ['item_id' => '0190a1b2-0000-7000-8000-000000000002', 'name' => null, 'category' => null, 'views' => 70, 'add_to_cart' => 0, 'device_days' => 50, 'add_to_cart_rate' => 0.0],
            ],
        ];
    }

    /**
     * The second row: items the service has not named yet.
     *
     * @return array<string, mixed>
     */
    public static function topCategories(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'categories' => [
                ['category' => 'Pizza', 'category_token' => '0190a1b2-0000-7000-8000-0000000000c1', 'items' => 2, 'views' => 100, 'add_to_cart' => 25, 'device_days' => 50, 'add_to_cart_rate' => 0.25],
                ['category' => null, 'category_token' => null, 'items' => 1, 'views' => 70, 'add_to_cart' => 0, 'device_days' => 50, 'add_to_cart_rate' => 0.0],
            ],
        ];
    }

    /**
     * @return array{accounts: list<array{token: string, name: string, domain: string|null, logo_url: string|null}>}
     */
    public static function accounts(): array
    {
        return [
            'accounts' => [
                ['token' => self::ACCOUNT_TOKEN, 'name' => 'Stub Pizza', 'domain' => 'stub-pizza.test', 'logo_url' => 'https://assets.dots.live/misteram-public/stub-logo.webp'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function topPages(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'pages' => [
                ['page' => 'shop.test/menu', 'views' => 12, 'device_days' => 5],
                ['page' => 'MenuScreen', 'views' => 8, 'device_days' => 3],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function hourlyVisits(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'hours' => self::hours(),
            'weekdays' => [
                ['weekday' => 1, 'events' => 20, 'device_hours' => 6],
                ['weekday' => 2, 'events' => 12, 'device_hours' => 5],
                ['weekday' => 3, 'events' => 0, 'device_hours' => 0],
                ['weekday' => 4, 'events' => 0, 'device_hours' => 0],
                ['weekday' => 5, 'events' => 0, 'device_hours' => 0],
                ['weekday' => 6, 'events' => 0, 'device_hours' => 0],
                ['weekday' => 7, 'events' => 0, 'device_hours' => 0],
            ],
        ];
    }

    /**
     * Item views (the dish card) are optional: people can add to cart straight from the menu.
     * The tracking numbers are null unless the channel is "all", like the service.
     *
     * @return array<string, mixed>
     */
    public static function funnel(StatsRequestDTO $request, FunnelChannel $channel = FunnelChannel::ALL): array
    {
        return [
            'filters' => self::filters($request),
            'channel' => $channel->value,
            'steps' => [
                self::funnelStep('sessions', 'Visit', 150, null, 100.0, false),
                self::funnelStep('menus', 'Company menu', 120, 80.0, 80.0, false),
                self::funnelStep('item_views', 'Dish card', 60, 50.0, 40.0, true),
                self::funnelStep('add_to_cart', 'Added to cart', 45, 75.0, 30.0, false),
                self::funnelStep('cart_views', 'Cart opened', 40, 88.89, 26.67, false),
                self::funnelStep('checkouts', 'Checkout', 30, 75.0, 20.0, false),
                self::funnelStep('orders', 'Order placed', 2, 6.67, 1.33, false),
            ],
            'checkout_steps' => [
                self::funnelStep('checkouts', 'Checkout opened', 30, null, 100.0, false),
                self::funnelStep('verification_shown', 'Phone verification shown', 12, null, 40.0, false),
                self::funnelStep('sms_sent', 'SMS code sent', 10, null, 33.33, false),
                self::funnelStep('captchas', 'Captcha shown', 0, null, 0.0, false),
                self::funnelStep('payment_info', 'Payment details entered', 4, null, 13.33, false),
                self::funnelStep('orders', 'Order placed', 2, null, 6.67, false),
            ],
            'orders' => [
                'tracked' => 2,
                'outcomes' => [
                    ['key' => 'completed', 'label' => 'Completed', 'orders' => 1, 'percent_of_orders' => 50.0],
                    ['key' => 'cancelled', 'label' => 'Cancelled', 'orders' => 1, 'percent_of_orders' => 50.0],
                ],
                'cancel_reasons' => [
                    ['key' => '9', 'label' => 'Not accepted in time', 'orders' => 1, 'percent_of_orders' => 100.0],
                ],
            ],
            'tracking' => self::funnelTracking($channel),
            'revenue' => ['tracked_cents' => 40000, 'completed_cents' => 30000, 'average_order_cents' => 20000],
        ];
    }

    /**
     * Activity on Monday at lunch and every evening; the other cells are zero.
     *
     * @return array<string, mixed>
     */
    public static function heatmap(StatsRequestDTO $request, HeatmapMetric $metric = HeatmapMetric::SESSIONS): array
    {
        $weekdays = [];
        for ($weekday = 1; $weekday <= self::DAYS_IN_WEEK; $weekday++) {
            $weekdays[] = ['weekday' => $weekday, 'hours' => self::heatmapHours($weekday)];
        }

        return [
            'filters' => self::filters($request),
            'metric' => $metric->value,
            'max_value' => 2.0,
            'weekdays' => $weekdays,
        ];
    }

    /**
     * The last source had sessions but no orders.
     *
     * @return array<string, mixed>
     */
    public static function sources(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'total_sessions' => 50,
            'sources' => [
                ['name' => 'Instagram', 'kind' => 'paid', 'sessions' => 40, 'ordering_sessions' => 4, 'conversion_percent' => 10.0],
                ['name' => 'Direct', 'kind' => 'direct', 'sessions' => 8, 'ordering_sessions' => 1, 'conversion_percent' => 12.5],
                ['name' => 'App (iOS)', 'kind' => 'app', 'sessions' => 2, 'ordering_sessions' => 0, 'conversion_percent' => 0.0],
            ],
            'campaigns' => [
                ['name' => 'autumn', 'kind' => 'Instagram', 'sessions' => 40, 'ordering_sessions' => 4, 'conversion_percent' => 10.0],
            ],
        ];
    }

    /**
     * Devices: two iPhone models (one named), OS versions merged over platforms, one browser, app versions per platform.
     *
     * @return array<string, mixed>
     */
    public static function devices(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'dimensions' => [
                'device_model' => [
                    ['value' => 'iPhone17,2', 'label' => 'iPhone 16 Pro Max', 'platform' => 'ios', 'devices' => 30, 'sessions' => 60, 'share_percent' => 75.0],
                    ['value' => 'SM-S918B', 'label' => 'SM-S918B', 'platform' => 'android', 'devices' => 10, 'sessions' => 20, 'share_percent' => 25.0],
                ],
                'os_version' => [
                    ['value' => 'iOS 18', 'label' => 'iOS 18', 'platform' => 'ios,web', 'devices' => 80, 'sessions' => 160, 'share_percent' => 80.0],
                    ['value' => 'Windows 10', 'label' => 'Windows 10', 'platform' => 'web', 'devices' => 20, 'sessions' => 40, 'share_percent' => 20.0],
                ],
                'browser' => [
                    ['value' => 'Chrome 141', 'label' => 'Chrome 141', 'platform' => 'web', 'devices' => 20, 'sessions' => 40, 'share_percent' => 100.0],
                ],
                'app_version' => [
                    ['value' => '5.10.1', 'label' => '5.10.1', 'platform' => 'ios', 'devices' => 24, 'sessions' => 48, 'share_percent' => 80.0],
                    ['value' => '5.6.2', 'label' => '5.6.2', 'platform' => 'ios', 'devices' => 6, 'sessions' => 12, 'share_percent' => 20.0],
                ],
            ],
        ];
    }

    /**
     * Installs: iOS and Android over two days, 10 installs in the period before.
     *
     * @return array<string, mixed>
     */
    public static function installs(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'installs' => [
                'installs' => 24,
                'updates' => 30,
                'previous_installs' => 10,
                'previous_updates' => 0,
                'platforms' => [
                    ['platform' => 'android', 'installs' => 8, 'updates' => 0],
                    ['platform' => 'ios', 'installs' => 16, 'updates' => 30],
                ],
                'days' => [
                    ['date' => '2026-11-10', 'installs' => 20, 'updates' => 0],
                    ['date' => '2026-11-11', 'installs' => 4, 'updates' => 30],
                ],
            ],
        ];
    }

    /**
     * Sidebar menu taps over 30 days: «Кешбек» most tapped, 4 taps on the last day.
     *
     * @return array<string, mixed>
     */
    public static function sidebarMenuClicks(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'items' => [
                ['item_id' => 'cashback', 'clicks' => 24, 'sessions' => 20, 'last_day_clicks' => 4],
                ['item_id' => 'home', 'clicks' => 12, 'sessions' => 12, 'last_day_clicks' => 0],
            ],
        ];
    }

    /**
     * QR scans over two days: 30 scans (12 to the App Store, 10 to Google Play, 8 apps page views) and 5 store
     * buttons tapped on the apps page, from two placements.
     *
     * @return array<string, mixed>
     */
    public static function qrScans(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'qr_scans' => [
                'totals' => self::qrScanCounts(30, 12, 10, 8, 2, 3),
                'sources' => [
                    ['src' => 'table_tent'] + self::qrScanCounts(22, 12, 10, 0, 2, 3),
                    ['src' => 'flyer'] + self::qrScanCounts(8, 0, 0, 8, 0, 0),
                ],
                'platforms' => [
                    ['platform' => 'ios'] + self::qrScanCounts(12, 12, 0, 0, 0, 0),
                    ['platform' => 'android'] + self::qrScanCounts(10, 0, 10, 0, 0, 0),
                    ['platform' => 'other'] + self::qrScanCounts(8, 0, 0, 8, 2, 3),
                ],
                'days' => [
                    ['date' => '2026-11-24'] + self::qrScanCounts(10, 0, 10, 0, 0, 0),
                    ['date' => '2026-11-25'] + self::qrScanCounts(20, 12, 0, 8, 2, 3),
                ],
            ],
        ];
    }

    /**
     * @return array<string, int>
     */
    private static function qrScanCounts(int $scans, int $redirectsIos, int $redirectsAndroid, int $fallbackViews, int $appStoreClicks, int $googlePlayClicks): array
    {
        return [
            'scans' => $scans,
            'redirects_ios' => $redirectsIos,
            'redirects_android' => $redirectsAndroid,
            'fallback_views' => $fallbackViews,
            'store_clicks' => $appStoreClicks + $googlePlayClicks,
            'app_store_clicks' => $appStoreClicks,
            'google_play_clicks' => $googlePlayClicks,
        ];
    }

    /**
     * Push: 1 000 sent over two days (900 campaign, 100 order), 27 opened; 800 sent in the period before.
     *
     * @return array<string, mixed>
     */
    public static function push(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'push' => [
                'total' => ['sent' => 1000, 'failed' => 3, 'delivered' => 0, 'opened' => 27, 'open_rate_percent' => 2.7, 'delivery_rate_percent' => 0.0],
                'previous_total' => ['sent' => 800, 'failed' => 1, 'delivered' => 0, 'opened' => 8, 'open_rate_percent' => 1.0, 'delivery_rate_percent' => 0.0],
                'kinds' => [
                    ['kind' => 'campaign', 'sent' => 900, 'failed' => 0, 'delivered' => 0, 'opened' => 27, 'open_rate_percent' => 3.0, 'delivery_rate_percent' => 0.0],
                    ['kind' => 'order', 'sent' => 100, 'failed' => 3, 'delivered' => 0, 'opened' => 0, 'open_rate_percent' => 0.0, 'delivery_rate_percent' => 0.0],
                ],
                'days' => [
                    ['date' => '2026-11-10', 'sent' => 1000, 'failed' => 3, 'delivered' => 0, 'opened' => 27, 'open_rate_percent' => 2.7, 'delivery_rate_percent' => 0.0],
                    ['date' => '2026-11-11', 'sent' => 0, 'failed' => 0, 'delivered' => 0, 'opened' => 0, 'open_rate_percent' => null, 'delivery_rate_percent' => null],
                ],
            ],
        ];
    }

    /**
     * Session duration: 100 web sessions (average 3 min) and 40 iOS sessions (average 7 min).
     *
     * @return array<string, mixed>
     */
    public static function sessionDuration(StatsRequestDTO $request): array
    {
        return [
            'filters' => self::filters($request),
            'session_duration' => [
                'buckets' => ['under_10s', 'from_10s_to_1m', 'from_1m_to_3m', 'from_3m_to_10m', 'from_10m_to_30m', 'over_30m'],
                'max_session_seconds' => 14400,
                'rows' => [
                    ['platform' => 'web', 'label' => 'Website', 'sessions' => 100, 'total_seconds' => 18000, 'average_seconds' => 180.0, 'median_bucket' => 'from_10s_to_1m', 'buckets' => ['under_10s' => 45, 'from_10s_to_1m' => 18, 'from_1m_to_3m' => 15, 'from_3m_to_10m' => 13, 'from_10m_to_30m' => 7, 'over_30m' => 2]],
                    ['platform' => 'ios', 'label' => 'iOS', 'sessions' => 40, 'total_seconds' => 16800, 'average_seconds' => 420.0, 'median_bucket' => 'from_1m_to_3m', 'buckets' => ['under_10s' => 8, 'from_10s_to_1m' => 10, 'from_1m_to_3m' => 7, 'from_3m_to_10m' => 7, 'from_10m_to_30m' => 6, 'over_30m' => 2]],
                    ['platform' => 'all', 'label' => 'All platforms', 'sessions' => 140, 'total_seconds' => 34800, 'average_seconds' => 248.6, 'median_bucket' => 'from_10s_to_1m', 'buckets' => ['under_10s' => 53, 'from_10s_to_1m' => 28, 'from_1m_to_3m' => 22, 'from_3m_to_10m' => 20, 'from_10m_to_30m' => 13, 'over_30m' => 4]],
                ],
            ],
        ];
    }

    /**
     * Three dishes: one opened often but rarely added, one that sells well, one ordered by phone only. With $itemIds
     * (like the service): exactly those dishes in the given order, a dish the stub does not know with zeros.
     *
     * @param  list<string>  $itemIds
     * @return array<string, mixed>
     */
    public static function itemFunnel(StatsRequestDTO $request, array $itemIds = []): array
    {
        $rowsByItemId = [
            '0193b091-0000-7000-8000-00000000000a' => self::itemFunnelRow('0193b091-0000-7000-8000-00000000000a', 'Sushi set «Krevetos»', 'Sets', [30, 24, 8, 8, 2, 0, 0, 0, 0], true),
            '0193b091-0000-7000-8000-00000000000b' => self::itemFunnelRow('0193b091-0000-7000-8000-00000000000b', 'Pizza «Halia»', 'Pizza', [12, 10, 7, 7, 1, 6, 5, 7, 8], false),
            '0193b091-0000-7000-8000-00000000000c' => self::itemFunnelRow('0193b091-0000-7000-8000-00000000000c', null, null, [0, 0, 0, 0, 0, 0, 0, 0, 2], false),
        ];

        $rows = array_values($rowsByItemId);
        if ($itemIds !== []) {
            $rows = self::pickItemFunnelRows($rowsByItemId, $itemIds);
        }

        return [
            'filters' => self::filters($request),
            'min_view_sessions_for_rates' => 20,
            'items' => $rows,
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $rowsByItemId
     * @param  list<string>  $itemIds
     * @return list<array<string, mixed>>
     */
    private static function pickItemFunnelRows(array $rowsByItemId, array $itemIds): array
    {
        $pickedRows = [];
        foreach ($itemIds as $itemId) {
            $itemId = strtolower($itemId);
            $pickedRows[] = $rowsByItemId[$itemId] ?? self::itemFunnelRow($itemId, null, null, [0, 0, 0, 0, 0, 0, 0, 0, 0], false);
        }

        return $pickedRows;
    }

    /**
     * Three days, newest first; the oldest day has no data.
     *
     * @return array<string, mixed>
     */
    public static function itemDaily(StatsRequestDTO $request, string $itemId): array
    {
        return [
            'filters' => self::filters($request),
            'item' => ['item_id' => strtolower($itemId), 'name' => 'Pizza «Halia»', 'category' => 'Pizza'],
            'days' => [
                array_merge(['date' => '2026-11-14'], self::itemCounts([6, 5, 4, 4, 0, 4, 3, 4, 5])),
                array_merge(['date' => '2026-11-13'], self::itemCounts([6, 5, 3, 3, 1, 2, 2, 3, 3])),
                array_merge(['date' => '2026-11-12'], self::itemCounts([0, 0, 0, 0, 0, 0, 0, 0, 0])),
            ],
        ];
    }

    /**
     * @param  array{0: int, 1: int, 2: int, 3: int, 4: int, 5: int, 6: int, 7: int, 8: int}  $counts
     * @return array<string, mixed>
     */
    private static function itemFunnelRow(string $itemId, ?string $name, ?string $category, array $counts, bool $ratesReliable): array
    {
        return array_merge(
            ['item_id' => $itemId, 'name' => $name, 'category' => $category],
            self::itemCounts($counts),
            ['rates_reliable' => $ratesReliable],
        );
    }

    /**
     * $counts in order: views, view sessions, adds, add sessions, «+» adds, orders, completed orders, quantity,
     * orders of all channels.
     *
     * @param  array{0: int, 1: int, 2: int, 3: int, 4: int, 5: int, 6: int, 7: int, 8: int}  $counts
     * @return array<string, int|float|null>
     */
    private static function itemCounts(array $counts): array
    {
        [$views, $viewSessions, $addToCart, $addSessions, $addToCartPlus, $orders, $completedOrders, $quantity, $ordersAllChannels] = $counts;

        return [
            'views' => $views,
            'view_sessions' => $viewSessions,
            'add_to_cart' => $addToCart,
            'add_sessions' => $addSessions,
            'add_to_cart_plus' => $addToCartPlus,
            'orders' => $orders,
            'completed_orders' => $completedOrders,
            'quantity' => $quantity,
            'orders_all_channels' => $ordersAllChannels,
            'view_to_cart_rate' => self::stubRate($addSessions, $viewSessions),
            'cart_to_order_rate' => self::stubRate($orders, $addSessions),
            'view_to_order_rate' => self::stubRate($orders, $viewSessions),
        ];
    }

    private static function stubRate(int $count, int $base): ?float
    {
        if ($base === 0) {
            return null;
        }

        return round($count / $base, 4);
    }

    /**
     * A photo A/B test (DEV-19095) with the current photo (A) and a new one (B): B is opened and added more often.
     * Two items, both variants, impressions on the menu and in search. Ids are the stub tokens above.
     *
     * @return array<string, mixed>
     */
    public static function photoTestStats(): array
    {
        return [
            'variants' => [
                [
                    'variantId' => self::PHOTO_VARIANT_A,
                    'impressions' => 1200,
                    'impressionSessions' => 300,
                    'clicks' => 90,
                    'clickSessions' => 70,
                    'addToCart' => 30,
                    'addSessions' => 25,
                ],
                [
                    'variantId' => self::PHOTO_VARIANT_B,
                    'impressions' => 1150,
                    'impressionSessions' => 290,
                    'clicks' => 120,
                    'clickSessions' => 95,
                    'addToCart' => 41,
                    'addSessions' => 33,
                ],
            ],
            'items' => [
                ['itemId' => self::PHOTO_TEST_ITEM_1, 'variantId' => self::PHOTO_VARIANT_A, 'impressions' => 700, 'clicks' => 50, 'addToCart' => 18],
                ['itemId' => self::PHOTO_TEST_ITEM_1, 'variantId' => self::PHOTO_VARIANT_B, 'impressions' => 680, 'clicks' => 72, 'addToCart' => 25],
                ['itemId' => self::PHOTO_TEST_ITEM_2, 'variantId' => self::PHOTO_VARIANT_A, 'impressions' => 500, 'clicks' => 40, 'addToCart' => 12],
                ['itemId' => self::PHOTO_TEST_ITEM_2, 'variantId' => self::PHOTO_VARIANT_B, 'impressions' => 470, 'clicks' => 48, 'addToCart' => 16],
            ],
            'surfaces' => [
                ['variantId' => self::PHOTO_VARIANT_A, 'surface' => 'menu', 'impressions' => 1000, 'impressionSessions' => 280],
                ['variantId' => self::PHOTO_VARIANT_A, 'surface' => 'search', 'impressions' => 200, 'impressionSessions' => 60],
                ['variantId' => self::PHOTO_VARIANT_B, 'surface' => 'menu', 'impressions' => 950, 'impressionSessions' => 270],
                ['variantId' => self::PHOTO_VARIANT_B, 'surface' => 'search', 'impressions' => 200, 'impressionSessions' => 58],
            ],
        ];
    }

    /**
     * One period per day of the request period, or one per month with $group 'month'. The website converts worse
     * than the apps; the hints are one of each code.
     *
     * @return array<string, mixed>
     */
    public static function conversion(StatsRequestDTO $request, string $group = 'day'): array
    {
        $periodNames = [];
        foreach (self::periodDates($request) as $date) {
            $periodName = $date;
            if ($group === 'month') {
                $periodName = substr($date, 0, 7);
            }

            $periodNames[$periodName] = true;
        }

        $periods = [];
        foreach (array_keys($periodNames) as $periodName) {
            $periods[] = [
                'period' => (string) $periodName,
                'channels' => self::conversionChannels([1000, 45, 100, 50], [400, 36, 100, 80], [200, 14, 50, 35]),
            ];
        }

        return [
            'filters' => self::filters($request),
            'group' => $group,
            'channels' => ['web', 'ios', 'android', 'all'],
            'periods' => $periods,
            'totals' => self::conversionChannels([7000, 315, 700, 350], [2800, 252, 700, 560], [1400, 98, 350, 245]),
            'previous_totals' => self::conversionChannels([6000, 330, 600, 300], [2500, 225, 600, 470], [1200, 84, 300, 210]),
            'hints' => [
                ['code' => 'website_checkout_gap', 'channel' => 'web', 'values' => ['website_rate' => 0.5, 'apps_rate' => 0.7714, 'checkout_sessions' => 700, 'extra_orders' => 190]],
                ['code' => 'conversion_change', 'channel' => 'web', 'values' => ['rate' => 0.045, 'previous_rate' => 0.055]],
                ['code' => 'weakest_day', 'channel' => 'web', 'values' => ['date' => self::DATE_FROM, 'rate' => 0.03, 'period_rate' => 0.045]],
            ],
        ];
    }

    /**
     * Each channel: visits, orders, checkout sessions, purchase sessions; "all" is their sum.
     *
     * @param  array{0: int, 1: int, 2: int, 3: int}  $web
     * @param  array{0: int, 1: int, 2: int, 3: int}  $ios
     * @param  array{0: int, 1: int, 2: int, 3: int}  $android
     * @return array<string, array<string, int|float|null>>
     */
    private static function conversionChannels(array $web, array $ios, array $android): array
    {
        $all = [
            $web[0] + $ios[0] + $android[0],
            $web[1] + $ios[1] + $android[1],
            $web[2] + $ios[2] + $android[2],
            $web[3] + $ios[3] + $android[3],
        ];

        return [
            'web' => self::conversionCounts($web),
            'ios' => self::conversionCounts($ios),
            'android' => self::conversionCounts($android),
            'all' => self::conversionCounts($all),
        ];
    }

    /**
     * @param  array{0: int, 1: int, 2: int, 3: int}  $counts
     * @return array<string, int|float|null>
     */
    private static function conversionCounts(array $counts): array
    {
        [$visits, $orders, $checkoutSessions, $purchaseSessions] = $counts;

        return [
            'visits' => $visits,
            'orders' => $orders,
            'conversion_rate' => self::stubRate($orders, $visits),
            'checkout_sessions' => $checkoutSessions,
            'purchase_sessions' => $purchaseSessions,
            'checkout_to_order_rate' => self::stubRate($purchaseSessions, $checkoutSessions),
        ];
    }

    /**
     * Repeat buyers: monthly cohorts with offsets M1–M3. The device views: weekly cohorts with offsets W1–W8.
     * The oldest cohort is mixed; null percents are periods that have not happened yet.
     *
     * @return array<string, mixed>
     */
    public static function retention(StatsRequestDTO $request, RetentionView $view = RetentionView::REPEAT_BUYERS): array
    {
        if ($view === RetentionView::REPEAT_BUYERS) {
            return [
                'account' => $request->getAccountPathSegment(),
                'view' => $view->value,
                'period' => 'month',
                'offsets' => ['M1', 'M2', 'M3'],
                'cohorts' => [
                    ['start_date' => '2026-08-01', 'label' => 'August 2026', 'size' => 80, 'percents' => [25.0, 18.75, null], 'is_mixed' => true],
                    ['start_date' => '2026-09-01', 'label' => 'September 2026', 'size' => 50, 'percents' => [20.0, null, null], 'is_mixed' => false],
                    ['start_date' => '2026-10-01', 'label' => 'October 2026', 'size' => 40, 'percents' => [null, null, null], 'is_mixed' => false],
                ],
            ];
        }

        return [
            'account' => $request->getAccountPathSegment(),
            'view' => $view->value,
            'period' => 'week',
            'offsets' => ['W1', 'W2', 'W3', 'W4', 'W5', 'W6', 'W7', 'W8'],
            'cohorts' => [
                ['start_date' => '2026-10-19', 'label' => 'Week of 19 Oct', 'size' => 120, 'percents' => [30.0, 22.5, null, null, null, null, null, null], 'is_mixed' => true],
                ['start_date' => '2026-10-26', 'label' => 'Week of 26 Oct', 'size' => 90, 'percents' => [28.89, null, null, null, null, null, null, null], 'is_mixed' => false],
            ],
        ];
    }

    /**
     * @return array{account: string, date_from: string, date_to: string, platform: string|null, limit: int}
     */
    public static function filters(StatsRequestDTO $request): array
    {
        return [
            'account' => $request->getAccountPathSegment(),
            'date_from' => $request->getDateFrom() ?? self::DATE_FROM,
            'date_to' => $request->getDateTo() ?? self::DATE_TO,
            'platform' => $request->getPlatform()?->value,
            'limit' => $request->getLimit() ?? self::DEFAULT_LIMIT,
        ];
    }

    /**
     * @return list<array<string, int|string>>
     */
    private static function overviewDaily(StatsRequestDTO $request): array
    {
        $daily = [];
        foreach (self::periodDates($request) as $dayIndex => $date) {
            $daily[] = ['date' => $date] + self::counters(100 + $dayIndex, 20, 70, 30, 6, 2, 2, 10);
        }

        return $daily;
    }

    /**
     * @return list<array{date: string, dau: int, wau: int, mau: int}>
     */
    private static function activeUsersDaily(StatsRequestDTO $request): array
    {
        $daily = [];
        foreach (self::periodDates($request) as $dayIndex => $date) {
            $daily[] = ['date' => $date, 'dau' => 12 + $dayIndex, 'wau' => 40, 'mau' => 90];
        }

        return $daily;
    }

    /**
     * Every day of the echoed period, Y-m-d, at most 366 (the service's range limit).
     *
     * @return list<string>
     */
    private static function periodDates(StatsRequestDTO $request): array
    {
        $filters = self::filters($request);
        $firstDate = DateTimeImmutable::createFromFormat('!Y-m-d', $filters['date_from']);
        $lastDate = DateTimeImmutable::createFromFormat('!Y-m-d', $filters['date_to']);
        if ($firstDate === false || $lastDate === false) {
            return [];
        }

        $dates = [];
        $date = $firstDate;
        while ($date <= $lastDate) {
            $dates[] = $date->format('Y-m-d');
            if (count($dates) >= self::MAX_DAYS) {
                break;
            }

            $date = $date->modify('+1 day');
        }

        return $dates;
    }

    /**
     * Always 24 rows; the evening is busiest.
     *
     * @return list<array{hour: int, events: int, device_hours: int}>
     */
    private static function hours(): array
    {
        $hours = [];
        for ($hour = 0; $hour < self::HOURS_IN_DAY; $hour++) {
            $hours[] = ['hour' => $hour, 'events' => 0, 'device_hours' => 0];
        }

        $hours[12] = ['hour' => 12, 'events' => 7, 'device_hours' => 3];
        $hours[19] = ['hour' => 19, 'events' => 25, 'device_hours' => 8];

        return $hours;
    }

    /**
     * @return array{key: string, label: string, sessions: int, percent_of_previous: float|null, percent_of_start: float|null, optional: bool}
     */
    private static function funnelStep(string $key, string $label, int $sessions, ?float $percentOfPrevious, ?float $percentOfStart, bool $optional): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'sessions' => $sessions,
            'percent_of_previous' => $percentOfPrevious,
            'percent_of_start' => $percentOfStart,
            'optional' => $optional,
        ];
    }

    /**
     * @return array{livesite_orders: int|null, matched_orders: int|null, coverage_percent: float|null}
     */
    private static function funnelTracking(FunnelChannel $channel): array
    {
        if ($channel !== FunnelChannel::ALL) {
            return ['livesite_orders' => null, 'matched_orders' => null, 'coverage_percent' => null];
        }

        return ['livesite_orders' => 3, 'matched_orders' => 2, 'coverage_percent' => 66.67];
    }

    /**
     * Always 24 values.
     *
     * @return list<float>
     */
    private static function heatmapHours(int $weekday): array
    {
        $hours = array_fill(0, self::HOURS_IN_DAY, 0.0);
        $hours[19] = 1.5;
        if ($weekday === 1) {
            $hours[12] = 0.5;
            $hours[19] = 2.0;
        }

        return $hours;
    }

    /**
     * @return array<string, int>
     */
    private static function counters(int $events, int $sessions, int $pageViews, int $itemViews, int $addToCart, int $checkouts, int $purchases, int $deviceDays): array
    {
        return [
            'events' => $events,
            'sessions' => $sessions,
            'page_views' => $pageViews,
            'item_views' => $itemViews,
            'add_to_cart' => $addToCart,
            'checkouts' => $checkouts,
            'purchases' => $purchases,
            'device_days' => $deviceDays,
        ];
    }
}
