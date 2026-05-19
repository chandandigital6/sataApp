<?php

namespace App\Support;

use App\Services\PublicFrontCacheService;
use Illuminate\Support\Facades\Cache;
use App\Models\Admin\Category;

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
    if (self::$pendingFullWarm) {
        self::$pendingFullWarm = false;
        self::$pendingCategoryIds = [];
        self::$pendingHomeOnly = false;

        \Illuminate\Support\Facades\Cache::forget(\App\Services\PublicFrontCacheService::KEY_HOME);
        \Illuminate\Support\Facades\Cache::forget(\App\Services\PublicFrontCacheService::KEY_CHART);

        return;
    }

    $ids = array_values(array_unique(self::$pendingCategoryIds));
    self::$pendingCategoryIds = [];

    if ($ids !== []) {
        \Illuminate\Support\Facades\Cache::forget(\App\Services\PublicFrontCacheService::KEY_HOME);
        \Illuminate\Support\Facades\Cache::forget(\App\Services\PublicFrontCacheService::KEY_CHART);

        foreach ($ids as $id) {
            $category = \App\Models\Admin\Category::find($id);

            if ($category && !empty($category->url)) {
                \Illuminate\Support\Facades\Cache::forget(
                    \App\Services\PublicFrontCacheService::recordCacheKey($category->url)
                );
            }
        }

        self::$pendingHomeOnly = false;

        return;
    }

    if (self::$pendingHomeOnly) {
        self::$pendingHomeOnly = false;

        \Illuminate\Support\Facades\Cache::forget(\App\Services\PublicFrontCacheService::KEY_HOME);
    }
}
}
