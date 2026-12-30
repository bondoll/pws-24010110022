<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;

abstract class TestCase extends BaseTestCase
{
    protected function captureLog(string $channel = 'audit'): string
    {
        $logDir = storage_path('logs');
        File::ensureDirectoryExists($logDir);

        $pattern = $logDir . DIRECTORY_SEPARATOR . $channel . '*.log';
        foreach (glob($pattern) ?: [] as $file) {
            File::delete($file);
        }

        return $logDir . DIRECTORY_SEPARATOR . $channel . '-' . now()->format('Y-m-d') . '.log';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function logLines(string $channel = 'audit'): array
    {
        $logDir = storage_path('logs');
        $files = glob($logDir . DIRECTORY_SEPARATOR . $channel . '*.log') ?: [];
        if ($files === []) {
            return [];
        }

        sort($files);
        $lines = [];
        foreach ($files as $file) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                $decoded = json_decode($line, true);
                if (is_array($decoded)) {
                    $lines[] = $decoded;
                }
            }
        }

        return $lines;
    }
}