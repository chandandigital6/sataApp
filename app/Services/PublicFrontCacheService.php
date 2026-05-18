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
        return 'front.record.'.md5($slug);
    }

    public static function yearCacheKey(int $categoryId, int $year): string
    {
        return 'front.year.'.$categoryId.'.'.$year;
    }

    public function forgetRecordBySlug(string $slug): void
    {
        Cache::forget(self::recordCacheKey($slug));
    }

    public function buildHomeData(): array
    {
        $gridData = Advotisement::first();
        $fulldata = FullDetail::first();
        $advice = Advice::first();
        $link = Advotise::first();

        $service = new ResultTableService();
        $topData = TopAdvotisement::first();
        $data = $service->newTableResult();

        $service = new LatestResultService();
        $services = $service->currentResult();
        $nextservices = $service->nextResult();

        $categories = Category::with(['results' => function ($q) {
            $q->select('id', 'category_id', 'result', 'created_at');
        }])
            ->orderBy('time', 'ASC')
            ->where('section', 1)
            ->get();

        $results = collect();

        foreach ($categories as $category) {

            $todayResult = $category->todayResult();
            $lastDayResult = $category->lastDayResult();
            $latestResult = $category->latestResult();

            $results->push([
                'category_id' => $category->id,
                'title' => ucwords($category->title),
                'result' => $category->result,
                'time' => ucwords($category->time),
                'todayResult' => $todayResult ? $todayResult->result : null,
                'lastDayResult' => $lastDayResult ? $lastDayResult->result : null,
                'latestResult' => $latestResult ? $latestResult->result : null,
            ]);
        }

        $catesect = Category::with(['results' => function ($q) {
            $q->select('id', 'category_id', 'result', 'created_at');
        }])
            ->orderBy('time', 'ASC')
            ->where('section', 2)
            ->get();

        $ressect = collect();

        foreach ($catesect as $category) {

            $todayResult = $category->todayResult();
            $lastDayResult = $category->lastDayResult();
            $latestResult = $category->latestResult();

            $ressect->push([
                'category_id' => $category->id,
                'title' => ucwords($category->title),
                'result' => $category->result,
                'time' => ucwords($category->time),
                'todayResult' => $todayResult ? $todayResult->result : null,
                'lastDayResult' => $lastDayResult ? $lastDayResult->result : null,
                'latestResult' => $latestResult ? $latestResult->result : null,
            ]);
        }

        return [
            'results' => $results,
            'link' => $link,
            'data' => $data,
            'services' => $services,
            'gridData' => $gridData,
            'nextservices' => $nextservices,
            'fulldata' => $fulldata,
            'topData' => $topData,
            'advice' => $advice,
            'ressect' => $ressect,
        ];
    }

    public function buildChartData(): array
    {
        $service = new ResultTableService();

        $data = $service->newTableResult();
        $predata = $service->preTableResult();
        $presdata = $service->preLastTableResult();

        $service = new LatestResultService();
        $services = $service->currentResult();
        $nextservices = $service->nextResult();

        return [
            'data' => $data,
            'services' => $services,
            'predata' => $predata,
            'presdata' => $presdata,
            'nextservices' => $nextservices,
        ];
    }

    /**
     * @return array{results: mixed, category: Category}|null null if slug unknown
     */
    public function buildRecordDataBySlug(string $slug): ?array
    {
        $category = Category::where('url', $slug)->first();
        if (! $category) {
            return null;
        }

        $service = new ResultService();
        $results = $service->tableResultById($category->id);

        return [
            'results' => $results,
            'category' => $category,
        ];
    }

    /**
     * @return array{category: Category, results: mixed, year: int}
     */
    public function buildYearRecordData(Category $category, int $year): array
    {
        $services = new ResultService();
        $results = $services->YearResult($category->id, $year);

        return [
            'category' => $category,
            'results' => $results,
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
        $cachedData = Cache::get(self::KEY_HOME);
        if ($cachedData !== null) {
            return $cachedData;
        }

        Cache::lock(self::LOCK_HOME, 10)->block(5, function () {
            if (Cache::get(self::KEY_HOME) === null) {
                $this->putHome();
            }
        });

        return Cache::get(self::KEY_HOME) ?? $this->buildHomeData();
    }

    public function getOrWarmChart(): array
    {
        $cachedData = Cache::get(self::KEY_CHART);
        if ($cachedData !== null) {
            return $cachedData;
        }

        Cache::lock(self::LOCK_CHART, 10)->block(5, function () {
            if (Cache::get(self::KEY_CHART) === null) {
                $this->putChart();
            }
        });

        return Cache::get(self::KEY_CHART) ?? $this->buildChartData();
    }

    public function getOrWarmRecord(string $slug): ?array
    {
        $key = self::recordCacheKey($slug);
        $cachedData = Cache::get($key);
        if ($cachedData !== null) {
            return $cachedData;
        }

        $lockKey = self::LOCK_RECORD_PREFIX.md5($slug);
        Cache::lock($lockKey, 10)->block(5, function () use ($slug, $key) {
            if (Cache::get($key) === null) {
                $this->putRecordBySlug($slug);
            }
        });

        $data = Cache::get($key);

        return $data ?? $this->buildRecordDataBySlug($slug);
    }

    public function getOrWarmYearRecord(Category $category, int $year): array
    {
        $key = self::yearCacheKey($category->id, $year);
        $cachedData = Cache::get($key);
        if ($cachedData !== null) {
            return $cachedData;
        }

        $lockKey = self::LOCK_YEAR_PREFIX.$category->id.'.'.$year;
        Cache::lock($lockKey, 10)->block(5, function () use ($category, $year, $key) {
            if (Cache::get($key) === null) {
                $this->putYearRecord($category, $year);
            }
        });

        return Cache::get($key) ?? $this->buildYearRecordData($category, $year);
    }

    /**
     * @return int[] years to warm for a category (matches typical nav + DB)
     */
    public function yearsToWarmForCategory(int $categoryId): array
    {
        $fromDb = Result::query()
            ->where('category_id', $categoryId)
            ->selectRaw('DISTINCT YEAR(created_at) as y')
            ->pluck('y')
            ->map(fn ($y) => (int) $y)
            ->all();

        $navYears = [];
        $y = (int) now()->year;
        for ($i = 0; $i <= 2; $i++) {
            $navYears[] = $y - $i;
        }

        return array_values(array_unique(array_merge($fromDb, $navYears)));
    }

    public function putRecordAndYearsForCategory(int $categoryId): void
    {
        $category = Category::find($categoryId);
        if (! $category) {
            return;
        }
        $slug = $category->url ?? '';
        if ($slug !== '') {
            $this->putRecordBySlug($slug);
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

        foreach (Category::all() as $category) {
            $this->putRecordAndYearsForCategory($category->id);
        }
    }
}
