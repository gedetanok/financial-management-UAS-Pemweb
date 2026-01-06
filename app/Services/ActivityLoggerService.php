<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLoggerService
{
    /**
     * Log a create action.
     */
    public function logCreate(Model $model, ?string $description = null): ActivityLog
    {
        $modelName = class_basename($model);

        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create',
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => null,
            'new_values' => $this->getLoggableAttributes($model),
            'description' => $description ?? "Membuat {$modelName} baru dengan ID #{$model->id}",
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }

    /**
     * Log an update action with specific change detection.
     */
    public function logUpdate(Model $model, array $originalAttributes, ?string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $changes = $model->getChanges();
        $oldValues = array_intersect_key($originalAttributes, $changes);
        $newValues = $changes;

        // Build detailed description
        $changeDescriptions = [];
        foreach ($changes as $field => $newValue) {
            $oldValue = $originalAttributes[$field] ?? 'null';

            // Format values for better readability
            $formattedOld = $this->formatValue($field, $oldValue);
            $formattedNew = $this->formatValue($field, $newValue);

            $changeDescriptions[] = "Mengubah {$field} dari '{$formattedOld}' menjadi '{$formattedNew}'";
        }

        $autoDescription = $description ?? "Memperbarui {$modelName} ID #{$model->id}: " . implode(', ', $changeDescriptions);

        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update',
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => $autoDescription,
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }

    /**
     * Log a delete action.
     */
    public function logDelete(Model $model, ?string $description = null): ActivityLog
    {
        $modelName = class_basename($model);

        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete',
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => $this->getLoggableAttributes($model),
            'new_values' => null,
            'description' => $description ?? "Menghapus {$modelName} ID #{$model->id}",
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }

    /**
     * Get loggable attributes (exclude sensitive data).
     */
    protected function getLoggableAttributes(Model $model): array
    {
        $hidden = $model->getHidden();
        $attributes = $model->getAttributes();

        return array_diff_key($attributes, array_flip($hidden));
    }

    /**
     * Format value for logging (especially for amounts).
     */
    protected function formatValue(string $field, mixed $value): string
    {
        if ($value === null) {
            return 'null';
        }

        // Format amount fields as currency
        if (in_array($field, ['amount', 'total', 'price'])) {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        }

        return (string) $value;
    }
}
