<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasUuid
{
    /**
     * Boot function dari Laravel model untuk otomatis mengisi UUID.
     */
    protected static function bootHasUuid()
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Memberitahu Laravel bahwa model ini tidak menggunakan auto-incrementing ID.
     */
    public function getIncrementing()
    {
        return false;
    }

    /**
     * Memberitahu Laravel bahwa tipe key-nya adalah string (UUID).
     */
    public function getKeyType()
    {
        return 'string';
    }
}
