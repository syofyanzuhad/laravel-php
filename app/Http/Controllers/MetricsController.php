<?php

namespace App\Http\Controllers;

use App\Support\ResourceMetrics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MetricsController extends Controller
{
    public function metrics(): JsonResponse
    {
        $startNs = hrtime(true);
        $ruBefore = ResourceMetrics::sampleRusage();
        $ruAfter = ResourceMetrics::sampleRusage();
        $durationMs = (hrtime(true) - $startNs) / 1_000_000;
        $cpuUserMs = max(0.0, ($ruAfter['user_us'] - $ruBefore['user_us']) / 1000);
        $cpuSysMs = max(0.0, ($ruAfter['sys_us'] - $ruBefore['sys_us']) / 1000);

        return response()->json(ResourceMetrics::snapshot($durationMs, $cpuUserMs, $cpuSysMs));
    }

    public function benchmarkPage(): View
    {
        return view('benchmark', [
            'laravelVersion' => app()->version(),
        ]);
    }

    public function benchmarkApi(Request $request): JsonResponse
    {
        $items = (int) $request->query('items', 200);
        $work = (int) $request->query('work', 5000);

        return response()->json(ResourceMetrics::runWorkload($items, $work));
    }
}
