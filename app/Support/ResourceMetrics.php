<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Throwable;

class ResourceMetrics
{
    public static function sampleRusage(): array
    {
        $ru = function_exists('getrusage') ? getrusage() : [];
        $userUs = (($ru['ru_utime.tv_sec'] ?? 0) * 1_000_000) + ($ru['ru_utime.tv_usec'] ?? 0);
        $sysUs = (($ru['ru_stime.tv_sec'] ?? 0) * 1_000_000) + ($ru['ru_stime.tv_usec'] ?? 0);

        $rawRss = $ru['ru_maxrss'] ?? 0;
        if ($rawRss > 0) {
            $rssBytes = PHP_OS_FAMILY === 'Darwin' ? (float) $rawRss : (float) $rawRss * 1024.0;
            $rssMb = round($rssBytes / (1024 * 1024), 2);
        } else {
            $rssMb = round(memory_get_peak_usage(true) / (1024 * 1024), 2);
        }

        return [
            'user_us' => (int) $userUs,
            'sys_us' => (int) $sysUs,
            'rss_mb' => $rssMb,
            'nvcsw' => (int) ($ru['ru_nvcsw'] ?? 0),
            'nivcsw' => (int) ($ru['ru_nivcsw'] ?? 0),
            'minflt' => (int) ($ru['ru_minflt'] ?? 0),
            'majflt' => (int) ($ru['ru_majflt'] ?? 0),
        ];
    }

    public static function probeDatabase(): array
    {
        $driver = (string) config('database.default', 'sqlite');
        $startNs = hrtime(true);
        try {
            $userCount = (int) DB::table('users')->count();
            $pingMs = round((hrtime(true) - $startNs) / 1_000_000, 3);

            return [
                'connected' => true,
                'driver' => $driver,
                'ping_ms' => $pingMs,
                'user_count' => $userCount,
            ];
        } catch (Throwable $e) {
            $pingMs = round((hrtime(true) - $startNs) / 1_000_000, 3);

            return [
                'connected' => false,
                'driver' => $driver,
                'ping_ms' => $pingMs,
                'user_count' => 0,
                'error' => $e->getMessage(),
            ];
        }
    }

    private static function cpuCores(): int
    {
        if (PHP_OS_FAMILY === 'Darwin') {
            $val = @shell_exec('sysctl -n hw.ncpu 2>/dev/null');
            if ($val !== null && (int) trim($val) > 0) {
                return (int) trim($val);
            }
        } elseif (is_readable('/proc/cpuinfo')) {
            $cpuinfo = (string) file_get_contents('/proc/cpuinfo');
            preg_match_all('/^processor/m', $cpuinfo, $matches);
            if (count($matches[0]) > 0) {
                return count($matches[0]);
            }
        }

        return 1;
    }

    public static function snapshot(float $durationMs = 0.0, float $cpuUserMs = 0.0, float $cpuSysMs = 0.0, ?array $dbMetrics = null): array
    {
        $ru = self::sampleRusage();
        $heapMb = round(memory_get_usage(true) / (1024 * 1024), 2);
        $peakMb = round(memory_get_peak_usage(true) / (1024 * 1024), 2);
        $uptime = defined('LARAVEL_START') ? round(microtime(true) - LARAVEL_START, 2) : 0.0;
        $db = $dbMetrics ?? self::probeDatabase();

        return [
            'runtime' => [
                'framework' => 'laravel-php',
                'language' => 'PHP',
                'language_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'os' => strtolower(PHP_OS_FAMILY),
                'arch' => php_uname('m'),
                'cpu_cores' => self::cpuCores(),
                'allocator' => 'zend-emalloc',
                'pid' => getmypid() ?: 0,
                'uptime_sec' => $uptime,
            ],
            'request' => [
                'duration_ms' => round($durationMs, 3),
                'cpu_user_ms' => round($cpuUserMs, 3),
                'cpu_sys_ms' => round($cpuSysMs, 3),
                'cpu_total_ms' => round($cpuUserMs + $cpuSysMs, 3),
            ],
            'memory' => [
                'rss_mb' => $ru['rss_mb'],
                'heap_mb' => $heapMb,
                'peak_mb' => $peakMb,
                'gc_cycles' => 0,
            ],
            'process' => [
                'cpu_user_total_ms' => round($ru['user_us'] / 1000, 2),
                'cpu_sys_total_ms' => round($ru['sys_us'] / 1000, 2),
                'concurrency_units' => 1,
                'concurrency_label' => 'php_workers',
                'voluntary_ctx_switches' => $ru['nvcsw'],
                'involuntary_ctx_switches' => $ru['nivcsw'],
                'minor_page_faults' => $ru['minflt'],
                'major_page_faults' => $ru['majflt'],
            ],
            'database' => $db,
            'timestamp' => gmdate('Y-m-d\TH:i:s\Z'),
        ];
    }

    public static function runWorkload(int $itemsCount, int $workCount): array
    {
        $itemsCount = max(1, min(2000, $itemsCount));
        $workCount = max(0, min(200000, $workCount));

        $startNs = hrtime(true);
        $ruBefore = self::sampleRusage();

        $dbMetrics = self::probeDatabase();

        $computeStartNs = hrtime(true);
        $hash = 2166136261 & 0x7fffffff;
        for ($i = 0; $i < $workCount; $i++) {
            $hash = ($hash * 1664525 + 1013904223 + $i) & 0x7fffffff;
        }
        $computeMs = round((hrtime(true) - $computeStartNs) / 1_000_000, 3);

        $items = [];
        for ($i = 0; $i < $itemsCount; $i++) {
            $itemHash = ($hash + $i * 2654435761) & 0x7fffffff;
            $items[] = [
                'id' => $i + 1,
                'slug' => sprintf('item-%04d', $i + 1),
                'score' => round(($itemHash % 10000) / 100.0, 2),
                'checksum' => $itemHash,
                'tags' => ['benchmark', 'laravel-php', 'bucket-'.($i % 10)],
            ];
        }

        $ruAfter = self::sampleRusage();
        $durationMs = (hrtime(true) - $startNs) / 1_000_000;
        $cpuUserMs = max(0.0, ($ruAfter['user_us'] - $ruBefore['user_us']) / 1000);
        $cpuSysMs = max(0.0, ($ruAfter['sys_us'] - $ruBefore['sys_us']) / 1000);

        $snapshot = self::snapshot($durationMs, $cpuUserMs, $cpuSysMs, $dbMetrics);

        $workload = [
            'items' => $itemsCount,
            'work' => $workCount,
            'db_ok' => $dbMetrics['connected'],
            'db_ms' => $dbMetrics['ping_ms'],
            'compute_ms' => $computeMs,
            'user_count' => $dbMetrics['user_count'],
            'checksum' => $hash,
        ];
        if (isset($dbMetrics['error'])) {
            $workload['db_error'] = $dbMetrics['error'];
        }

        return array_merge($snapshot, [
            'workload' => $workload,
            'items' => $items,
        ]);
    }
}
