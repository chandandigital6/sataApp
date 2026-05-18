<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\PublicFrontCacheRefreshRegistry;

trait TriggersPublicCacheRefresh
{
    protected function refreshPublicCacheFull(): void
    {
        PublicFrontCacheRefreshRegistry::requestFullWarm();
    }

    protected function refreshPublicCacheForCategory(?int $categoryId): void
    {
        if ($categoryId === null) {
            return;
        }
        PublicFrontCacheRefreshRegistry::addCategoryId($categoryId);
    }

    protected function refreshPublicCacheHomeOnly(): void
    {
        PublicFrontCacheRefreshRegistry::requestHomeOnly();
    }
}
