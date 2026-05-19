<?php

namespace App\Observers;

use App\Models\Admin\Advotisement;
use App\Models\Admin\Advice;
use App\Models\Admin\Advotise;
use App\Models\Admin\Category;
use App\Models\Admin\FullDetail;
use App\Models\Admin\Result;
use App\Models\Admin\TopAdvotisement;
use App\Services\PublicFrontCacheService;
use App\Support\PublicFrontCacheRefreshRegistry;
use Illuminate\Database\Eloquent\Model;
class PublicFrontCacheObserver
{
    public function updating(Model $model): void
{
    if (! $model instanceof Category) {
        return;
    }

    if ($model->isDirty('url')) {
        $old = $model->getOriginal('url');

        if (! empty($old)) {
            app(PublicFrontCacheService::class)->forgetRecordBySlug((string) $old);
        }
    }
}

    /**
     * @param  \Illuminate\Database\Eloquent\Model  $model
     */
    public function saved($model): void
    {
        // if ($model instanceof Result) {
        //     PublicFrontCacheRefreshRegistry::addCategoryId((int) $model->category_id);

        //     return;
        // }

        // if ($model instanceof Category) {
        //     PublicFrontCacheRefreshRegistry::addCategoryId((int) $model->id);

        //     return;
        // }

        if ($model instanceof Advice
            || $model instanceof Advotisement
            || $model instanceof Advotise
            || $model instanceof FullDetail
            || $model instanceof TopAdvotisement) {
            PublicFrontCacheRefreshRegistry::requestHomeOnly();
        }
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Model  $model
     */
    public function deleted($model): void
    {
        if ($model instanceof Result) {
            PublicFrontCacheRefreshRegistry::addCategoryId((int) $model->category_id);

            return;
        }

        if ($model instanceof Category) {
            $slug = $model->getAttribute('url');
            if ($slug !== null && $slug !== '') {
                app(PublicFrontCacheService::class)->forgetRecordBySlug((string) $slug);
            }
            PublicFrontCacheRefreshRegistry::requestFullWarm();
        }
    }

   public function restored(Model $model): void
{
    if ($model instanceof Category) {
        PublicFrontCacheRefreshRegistry::requestFullWarm();
    }
}
}
