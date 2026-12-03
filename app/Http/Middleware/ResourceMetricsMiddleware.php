<?php

namespace App\Http\Middleware;

use App\Support\ResourceMetrics;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResourceMetricsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $startNs = hrtime(true);
        $ruBefore = ResourceMetrics::sampleRusage();

        $response = $next($request);

        $durationMs = (hrtime(true) - $startNs) / 1_000_000;
        $ruAfter = ResourceMetrics::sampleRusage();
        $cpuUserMs = max(0.0, ($ruAfter['user_us'] - $ruBefore['user_us']) / 1000);
        $cpuSysMs = max(0.0, ($ruAfter['sys_us'] - $ruBefore['sys_us']) / 1000);
        $heapMb = memory_get_usage(true) / (1024 * 1024);

        $response->headers->set('Server-Timing', sprintf('app;dur=%.3f', $durationMs));
        $response->headers->set('X-Runtime-Name', 'laravel-php');
        $response->headers->set('X-Request-Time-Ms', sprintf('%.3f', $durationMs));
        $response->headers->set('X-Memory-Rss-Mb', sprintf('%.2f', $ruAfter['rss_mb']));
        $response->headers->set('X-Memory-Heap-Mb', sprintf('%.2f', $heapMb));
        $response->headers->set('X-Cpu-Time-Ms', sprintf('%.3f', $cpuUserMs + $cpuSysMs));

        return $response;
    }
}
