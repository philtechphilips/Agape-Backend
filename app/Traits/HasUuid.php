<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasUuid
{
    protected static function bootHasUuid()
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Find a record by uuid or id. Never compare a uuid to the id column:
     * MySQL casts "107c5a0d-..." to 107 and would match a different record.
     */
    public static function findByUuidOrId($key)
    {
        return static::where(Str::isUuid($key) ? 'uuid' : 'id', $key)->first();
    }

    public function scopeWhereUuid($query, $uuid)
    {
        return $query->where('uuid', $uuid);
    }
}
