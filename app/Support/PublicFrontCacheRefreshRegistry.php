<?php

namespace App\Support;

use App\Services\PublicFrontCacheService;

/**
 * Coalesces public front cache rebuilds to one run per HTTP request (via terminating).
 * Safe to call from observers and controllers in the same request — flags merge.
 *
 * Writes that bypass Eloquent (DB::table, raw SQL, bulk insert) do not fire observers;
 * call runWarmAllNow() or hook the registry after those paths.
 */
class PublicFrontCacheRefreshRegistry
{
    private const TERMINATING_BOUND = 'public_front_cache_terminating_scheduled';

    /** @var bool */
    private static $pendingFullWarm = false;

    /** @var int[] */
    private static $pendingCategoryIds = [];

    /** @var bool */
    private static $pendingHomeOnly = false;

    public static function requestFullWarm(): void
    {
        self::$pendingFullWarm = true;
        self::$pendingCategoryIds = [];
        self::$pendingHomeOnly = false;
        self::ensureTerminatingRegistered();
    }

    public static function addCategoryId(int $categoryId): void
    {
        if ($categoryId <= 0) {
            return;
        }
        if (self::$pendingFullWarm) {
            self::ensureTerminatingRegistered();

            return;
        }
        self::$pendingCategoryIds[] = $categoryId;
        self::ensureTerminatingRegistered();
    }

    public static function requestHomeOnly(): void
    {
        if (self::$pendingFullWarm) {
            self::ensureTerminatingRegistered();

            return;
        }
        self::$pendingHomeOnly = true;
        self::ensureTerminatingRegistered();
    }

    /**
     * Run immediately (e.g. Artisan commands where terminating may not run).
     */
    public static function runWarmAllNow(): void
    {
        app(PublicFrontCacheService::class)->warmAll();
    }

    private static function ensureTerminatingRegistered(): void
    {
        if (app()->bound(self::TERMINATING_BOUND)) {
            return;
        }
        app()->instance(self::TERMINATING_BOUND, true);

        app()->terminating(function () {
            app()->forgetInstance(self::TERMINATING_BOUND);
            self::runDeferredFlush();
        });
    }

    private static function runDeferredFlush(): void
    {
        $svc = app(PublicFrontCacheService::class);

        if (self::$pendingFullWarm) {
            self::$pendingFullWarm = false;
            self::$pendingCategoryIds = [];
            self::$pendingHomeOnly = false;
            $svc->warmAll();

            return;
        }

        $ids = array_values(array_unique(self::$pendingCategoryIds));
        self::$pendingCategoryIds = [];

        if ($ids !== []) {
            $svc->putHome();
            $svc->putChart();
            foreach ($ids as $id) {
                $svc->putRecordAndYearsForCategory((int) $id);
            }
            self::$pendingHomeOnly = false;

            return;
        }

        if (self::$pendingHomeOnly) {
            self::$pendingHomeOnly = false;
            $svc->warmHomeOnly();
        }
    }
}
