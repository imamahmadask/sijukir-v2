<?php

namespace App\Models\Concerns;

use App\Support\AuditLogger;
use Illuminate\Database\Eloquent\Model;

trait LogsPdpActivity
{
    public static function bootLogsPdpActivity(): void
    {
        static::created(function (Model $model): void {
            AuditLogger::log(
                action: 'create',
                auditableType: class_basename($model),
                auditableId: $model->getKey(),
                description: 'Menambahkan data '.class_basename($model),
            );
        });

        static::updated(function (Model $model): void {
            $changedFields = array_values(array_diff(
                array_keys($model->getChanges()),
                ['updated_at', 'nik_hash']
            ));

            if ($changedFields === []) {
                return;
            }

            AuditLogger::log(
                action: 'update',
                auditableType: class_basename($model),
                auditableId: $model->getKey(),
                description: 'Memperbarui data '.class_basename($model),
                metadata: ['changed_fields' => $changedFields],
            );
        });

        static::deleted(function (Model $model): void {
            AuditLogger::log(
                action: 'delete',
                auditableType: class_basename($model),
                auditableId: $model->getKey(),
                description: 'Menghapus data '.class_basename($model),
            );
        });
    }
}
