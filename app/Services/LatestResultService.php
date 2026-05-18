<?php

namespace App\Services;

use App\Models\Admin\Category;
use App\Models\Admin\Result;
use Carbon\Carbon;

class LatestResultService
{
    public function currentResult()
    {
        $results = $this->currentResultFind(false);

        if ($results->isNotEmpty()) {
            return $results;
        }

        return $this->currentResultFind(true);
    }

    public function currentResultFind($latestOne = false)
    {
        $since = Carbon::now()->subMinutes(30)->toDateTimeString();

        $query = Result::with(['category.results' => function ($q) {
            $q->select('id', 'category_id', 'result', 'created_at', 'updated_at');
        }])->orderByDesc('created_at');

        if (! $latestOne) {
            $query->where(function ($q) use ($since) {
                $q->where('created_at', '>=', $since)
                    ->orWhere('updated_at', '>=', $since);
            });
        }

        $results = $query->get();

        if (! $latestOne) {
            $results = $results->unique('category_id')->values();
        }

        $formatted = $results->map(function ($result) {
            $category = $result->category;
            $lastDay = $category ? $category->lastDayResult() : null;
            $lastDayResult = $lastDay ? $lastDay->result : null;

            if ($this->isPlaceholderResult($lastDayResult)) {
                $lastDayResult = null;
            }

            return [
                'game_name' => $category ? $category->title : '',
                'game_time' => $category ? $category->time : '',
                'last_day_result' => $lastDayResult,
                'result' => $result->result,
            ];
        })->filter(function ($item) {
            return ! $this->isPlaceholderResult($item['result'] ?? null);
        })->values();

        return $latestOne ? $formatted->take(1)->values() : $formatted;
    }

    private function isPlaceholderResult($value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return in_array(strtolower(trim((string) $value)), ['na', 'n/a'], true);
    }
    public function nextResult()
    {
        $currentTime = Carbon::now()->toTimeString();

        $result = Category::whereTime('time', ">", $currentTime)->orderBy('time')->first();
        return $result;
    }

}

