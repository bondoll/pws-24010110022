<?php

namespace App\Observers;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    private const EXCLUDED_COLUMNS = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function created(Model $model): void
    {
        $changes = [];
        foreach ($this->filterAttributes($model->getAttributes()) as $col => $val) {
            $changes[$col] = [
                'old' => null,
                'new' => $val,
            ];
        }

        $this->writeLog($this->entityName($model) . '.created', $model, $changes);
    }

    public function updated(Model $model): void
    {
        $dirty = $this->filterAttributes($model->getChanges());
        if ($dirty === []) {
            return;
        }

        $original = $model->getOriginal();
        $changes = [];
        foreach ($dirty as $col => $newVal) {
            $changes[$col] = [
                'old' => $original[$col] ?? null,
                'new' => $newVal,
            ];
        }

        $this->writeLog($this->entityName($model) . '.updated', $model, $changes);
    }

    public function deleted(Model $model): void
    {
        $source = $model->getRawOriginal() ?: $model->getAttributes();
        $changes = [];
        foreach ($this->filterAttributes($source) as $col => $val) {
            $changes[$col] = [
                'old' => $val,
                'new' => null,
            ];
        }

        $this->writeLog($this->entityName($model) . '.deleted', $model, $changes);
    }

    public function restored(Model $model): void
    {
        $changes = [];
        foreach ($this->filterAttributes($model->getAttributes()) as $col => $val) {
            $changes[$col] = [
                'old' => null,
                'new' => $val,
            ];
        }

        $this->writeLog($this->entityName($model) . '.restored', $model, $changes);
    }

    private function writeLog(string $message, Model $model, array $changes): void
    {
        Log::channel('audit')->info($message, [
            'user_id' => auth('api')->id(),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }

    private function filterAttributes(array $attributes): array
    {
        return array_diff_key($attributes, array_flip(self::EXCLUDED_COLUMNS));
    }

    private function entityName(Model $model): string
    {
        return match (true) {
            $model instanceof Province => 'province',
            $model instanceof City => 'city',
            $model instanceof District => 'district',
            default => strtolower(class_basename($model)),
        };
    }
}