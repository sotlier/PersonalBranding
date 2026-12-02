<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            if (! $model->isDirty('title') && filled($model->getAttribute('slug'))) {
                return;
            }

            $baseSlug = Str::slug($model->getAttribute('title'));

            if ($baseSlug === '') {
                $baseSlug = Str::lower(Str::random(8));
            }

            $slug = $baseSlug;
            $suffix = 2;

            do {
                $query = $model->newQuery()->where('slug', $slug);

                if ($model->exists) {
                    $query->whereKeyNot($model->getKey());
                }

                if (! $query->exists()) {
                    break;
                }

                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            } while (true);

            $model->setAttribute('slug', $slug);
        });
    }
}
