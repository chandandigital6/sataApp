<?php

namespace App\Services;

use App\Models\Admin\Advotisement;
use App\Models\Admin\Advice;
use App\Models\Admin\Advotise;
use App\Models\Admin\Category;
use App\Models\Admin\FullDetail;
use App\Models\Admin\Result;
use App\Models\Admin\TopAdvotisement;
use App\Services\Record\ResultService;
use Illuminate\Support\Facades\Cache;

class PublicFrontCacheService
{
    public const KEY_HOME = 'front.home';
    public const KEY_CHART = 'front.chart';

    public const LOCK_HOME = 'homepage-lock';
    public const LOCK_CHART = 'chart-page-lock';

    public const LOCK_RECORD_PREFIX = 'front.record-lock.';
    public const LOCK_YEAR_PREFIX = 'front.year-lock.';

    public static function recordCacheKey(string $slug): string
    {
        return 'front.record.' . md5($slug);
    }

    public static function yearCacheKey(int $categoryId, int $year): string
    {
        return 'front.year.' . $categoryId . '.' . $year;
    }

    public function forgetRecordBySlug(string $slug): void
    {
        Cache::forget(self::recordCacheKey($slug));
    }

    public function buildHomeDataold(): array
    {
        $resultTableService = app(ResultTableService::class);
        $latestResultService = app(LatestResultService::class);

        $categories = Category::query()
            ->with(['results' => function ($q) {
                $q->select('id', 'category_id', 'result', 'created_at');
            }])
            ->whereIn('section', [1, 2])
            ->orderBy('time', 'ASC')
            ->get();

        $sectionOne = collect();
        $sectionTwo = collect();

        foreach ($categories as $category) {
            $row = [
                'category_id' => $category->id,
                'title' => ucwords($category->title),
                'result' => $category->result,
                'time' => ucwords($category->time),
                'todayResult' => optional($category->todayResult())->result,
                'lastDayResult' => optional($category->lastDayResult())->result,
                'latestResult' => optional($category->latestResult())->result,
            ];

            if ((int) $category->section === 1) {
                $sectionOne->push($row);
            } else {
                $sectionTwo->push($row);
            }
        }

        return [
            'results' => $sectionOne,
            'ressect' => $sectionTwo,

            'link' => Advotise::first(),
            'gridData' => Advotisement::first(),
            'fulldata' => FullDetail::first(),
            'advice' => Advice::first(),
            'topData' => TopAdvotisement::first(),

            'data' => $resultTableService->newTableResult(),

            'services' => $latestResultService->currentResult(),
            'nextservices' => $latestResultService->nextResult(),
        ];
    }


    public function buildHomeData(): array
{
    $resultTableService = app(ResultTableService::class);
    $latestResultService = app(LatestResultService::class);

    $categories = Category::query()
        ->whereIn('section', [1, 2])
        ->orderBy('time', 'ASC')
        ->get();

    $categoryIds = $categories->pluck('id');

    $today = now()->toDateString();
    $yesterday = now()->subDay()->toDateString();

    $todayResults = Result::query()
        ->whereIn('category_id', $categoryIds)
        ->whereDate('created_at', $today)
        ->latest('created_at')
        ->get()
        ->unique('category_id')
        ->pluck('result', 'category_id');

    $lastDayResults = Result::query()
        ->whereIn('category_id', $categoryIds)
        ->whereDate('created_at', $yesterday)
        ->latest('created_at')
        ->get()
        ->unique('category_id')
        ->pluck('result', 'category_id');

    $latestResults = Result::query()
        ->whereIn('category_id', $categoryIds)
        ->latest('created_at')
        ->get()
        ->unique('category_id')
        ->pluck('result', 'category_id');

    $results = collect();
    $ressect = collect();

    foreach ($categories as $category) {
        $row = [
            'category_id' => $category->id,
            'title' => ucwords($category->title),
            'result' => $category->result,
            'time' => ucwords($category->time),
            'todayResult' => $todayResults[$category->id] ?? null,
            'lastDayResult' => $lastDayResults[$category->id] ?? null,
            'latestResult' => $latestResults[$category->id] ?? null,
        ];

        if ((int) $category->section === 1) {
            $results->push($row);
        } else {
            $ressect->push($row);
        }
    }

    return [
        'results' => $results,
        'ressect' => $ressect,
        'link' => Advotise::first(),
        'data' => $resultTableService->newTableResult(),
        'services' => $latestResultService->currentResult(),
        'gridData' => Advotisement::first(),
        'nextservices' => $latestResultService->nextResult(),
        'fulldata' => FullDetail::first(),
        'topData' => TopAdvotisement::first(),
        'advice' => Advice::first(),
    ];
}


    public function buildChartData(): array
    {
        $resultTableService = app(ResultTableService::class);
        $latestResultService = app(LatestResultService::class);

        return [
            'data' => $resultTableService->newTableResult(),
            'predata' => $resultTableService->preTableResult(),
            'presdata' => $resultTableService->preLastTableResult(),

            'services' => $latestResultService->currentResult(),
            'nextservices' => $latestResultService->nextResult(),
        ];
    }

    public function buildRecordDataBySlug(string $slug): ?array
    {
        $category = Category::where('url', $slug)->first();

        if (! $category) {
            return null;
        }

        $resultService = app(ResultService::class);

        return [
            'results' => $resultService->tableResultById($category->id),
            'category' => $category,
        ];
    }

    public function buildYearRecordData(Category $category, int $year): array
    {
        $resultService = app(ResultService::class);

        return [
            'category' => $category,
            'results' => $resultService->YearResult($category->id, $year),
            'year' => $year,
        ];
    }

    public function putHome(): void
    {
        Cache::forever(self::KEY_HOME, $this->buildHomeData());
    }

    public function putChart(): void
    {
        Cache::forever(self::KEY_CHART, $this->buildChartData());
    }

    public function putRecordBySlug(string $slug): void
    {
        $payload = $this->buildRecordDataBySlug($slug);

        if ($payload === null) {
            Cache::forget(self::recordCacheKey($slug));
            return;
        }

        Cache::forever(self::recordCacheKey($slug), $payload);
    }

    public function putYearRecord(Category $category, int $year): void
    {
        Cache::forever(
            self::yearCacheKey($category->id, $year),
            $this->buildYearRecordData($category, $year)
        );
    }

    public function getOrWarmHome(): array
    {
        return $this->rememberForeverWithLock(
            self::KEY_HOME,
            self::LOCK_HOME,
            fn () => $this->buildHomeData()
        );
    }

    public function getOrWarmChart(): array
    {
        return $this->rememberForeverWithLock(
            self::KEY_CHART,
            self::LOCK_CHART,
            fn () => $this->buildChartData()
        );
    }

    public function getOrWarmRecord(string $slug): ?array
    {
        $key = self::recordCacheKey($slug);
        $lockKey = self::LOCK_RECORD_PREFIX . md5($slug);

        return $this->rememberForeverWithLock(
            $key,
            $lockKey,
            fn () => $this->buildRecordDataBySlug($slug)
        );
    }

    public function getOrWarmYearRecord(Category $category, int $year): array
    {
        $key = self::yearCacheKey($category->id, $year);
        $lockKey = self::LOCK_YEAR_PREFIX . $category->id . '.' . $year;

        return $this->rememberForeverWithLock(
            $key,
            $lockKey,
            fn () => $this->buildYearRecordData($category, $year)
        );
    }

    private function rememberForeverWithLock(string $key, string $lockKey, callable $callback): mixed
    {
        $cachedData = Cache::get($key);

        if ($cachedData !== null) {
            return $cachedData;
        }

        Cache::lock($lockKey, 10)->block(5, function () use ($key, $callback) {
            if (Cache::get($key) === null) {
                $data = $callback();

                if ($data !== null) {
                    Cache::forever($key, $data);
                }
            }
        });

        return Cache::get($key) ?? $callback();
    }

    public function yearsToWarmForCategory(int $categoryId): array
    {
        $fromDb = Result::query()
            ->where('category_id', $categoryId)
            ->selectRaw('DISTINCT YEAR(created_at) as y')
            ->pluck('y')
            ->map(fn ($y) => (int) $y)
            ->all();

        $currentYear = (int) now()->year;

        $navYears = [
            $currentYear,
            $currentYear - 1,
            $currentYear - 2,
        ];

        return array_values(array_unique(array_merge($fromDb, $navYears)));
    }

    public function putRecordAndYearsForCategory(int $categoryId): void
    {
        $category = Category::find($categoryId);

        if (! $category) {
            return;
        }

        if (! empty($category->url)) {
            $this->putRecordBySlug($category->url);
        }

        foreach ($this->yearsToWarmForCategory($categoryId) as $year) {
            $this->putYearRecord($category, $year);
        }
    }

    public function warmAfterResultChange(?int $categoryId): void
    {
        $this->putHome();
        $this->putChart();

        if ($categoryId !== null) {
            $this->putRecordAndYearsForCategory($categoryId);
        }
    }

    public function warmHomeOnly(): void
    {
        $this->putHome();
    }

    public function warmAll(): void
    {
        $this->putHome();
        $this->putChart();

        Category::query()
            ->select('id')
            ->chunkById(100, function ($categories) {
                foreach ($categories as $category) {
                    $this->putRecordAndYearsForCategory($category->id);
                }
            });
    }
}