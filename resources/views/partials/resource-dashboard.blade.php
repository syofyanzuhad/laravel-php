@php
    $m = \App\Support\ResourceMetrics::snapshot();
@endphp
<section id="resource-dashboard" style="width:100%;max-width:896px;margin-top:24px;font-family:ui-sans-serif,system-ui,sans-serif;color:#1b1b18;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:12px 18px;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;font-size:12px;">
            <span style="display:inline-block;width:10px;height:10px;border-radius:9999px;background:#10b981;"></span>
            <strong id="rd-framework" style="font-family:ui-monospace,monospace;font-size:14px;">{{ $m['runtime']['framework'] }}</strong>
            <span style="background:#f5f5f3;color:#706f6c;padding:2px 8px;border-radius:4px;font-family:ui-monospace,monospace;">{{ $m['runtime']['language'] }} {{ $m['runtime']['language_version'] }}</span>
            <span style="background:#f5f5f3;color:#706f6c;padding:2px 8px;border-radius:4px;font-family:ui-monospace,monospace;">{{ $m['runtime']['os'] }}/{{ $m['runtime']['arch'] }} · {{ $m['runtime']['cpu_cores'] }} cores</span>
            <span id="rd-pid" style="color:#706f6c;font-family:ui-monospace,monospace;">PID {{ $m['runtime']['pid'] }} · up {{ $m['runtime']['uptime_sec'] }}s</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:12px;">
            <label style="display:flex;align-items:center;gap:4px;color:#706f6c;cursor:pointer;">
                <input type="checkbox" id="rd-auto"> Auto (2s)
            </label>
            <button type="button" id="rd-refresh" style="border:1px solid #e3e3e0;background:#fff;color:#1b1b18;border-radius:4px;padding:4px 10px;cursor:pointer;font-weight:500;">Refresh</button>
            <a href="/metrics" target="_blank" style="border:1px solid #e3e3e0;background:#fff;color:#1b1b18;border-radius:4px;padding:4px 10px;text-decoration:none;font-weight:500;">JSON</a>
            <a href="/benchmark" style="background:#1b1b18;color:#fff;border-radius:4px;padding:4px 10px;text-decoration:none;font-weight:500;">Full Page</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(195px,1fr));gap:12px;margin-top:12px;">
        <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:14px;">
            <div style="font-size:11px;color:#706f6c;text-transform:uppercase;">Server Execution</div>
            <div id="rd-server" style="font-family:ui-monospace,monospace;font-size:22px;font-weight:600;margin-top:4px;">{{ number_format($m['request']['duration_ms'], 3) }} ms</div>
            <div id="rd-cpu-split" style="font-family:ui-monospace,monospace;font-size:11px;color:#706f6c;margin-top:4px;">CPU: {{ number_format($m['request']['cpu_total_ms'], 3) }} ms</div>
        </div>
        <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:14px;">
            <div style="font-size:11px;color:#706f6c;text-transform:uppercase;">Browser Navigation</div>
            <div id="rd-ttfb" style="font-family:ui-monospace,monospace;font-size:22px;font-weight:600;margin-top:4px;">—</div>
            <div id="rd-nav-detail" style="font-family:ui-monospace,monospace;font-size:11px;color:#706f6c;margin-top:4px;">Measuring...</div>
        </div>
        <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:14px;">
            <div style="font-size:11px;color:#706f6c;text-transform:uppercase;">Memory Footprint</div>
            <div id="rd-rss" style="font-family:ui-monospace,monospace;font-size:22px;font-weight:600;margin-top:4px;">{{ number_format($m['memory']['rss_mb'], 2) }} MB</div>
            <div id="rd-mem-detail" style="font-family:ui-monospace,monospace;font-size:11px;color:#706f6c;margin-top:4px;">Heap: {{ number_format($m['memory']['heap_mb'], 2) }}MB · {{ $m['runtime']['allocator'] }}</div>
        </div>
        <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:14px;">
            <div style="font-size:11px;color:#706f6c;text-transform:uppercase;">Database ({{ $m['database']['driver'] }})</div>
            <div id="rd-db" style="font-family:ui-monospace,monospace;font-size:22px;font-weight:600;margin-top:4px;">{{ $m['database']['connected'] ? number_format($m['database']['ping_ms'], 2).' ms' : 'Offline' }}</div>
            <div id="rd-db-detail" style="font-family:ui-monospace,monospace;font-size:11px;color:#706f6c;margin-top:4px;">{{ $m['database']['connected'] ? 'users count: '.$m['database']['user_count'] : ($m['database']['error'] ?? 'Connection failed') }}</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:12px;margin-top:12px;">
        <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:14px;">
            <div style="font-size:12px;font-weight:600;margin-bottom:8px;">OS &amp; Process Telemetry</div>
            <div style="display:grid;grid-template-columns:1fr auto;gap:6px;font-family:ui-monospace,monospace;font-size:11px;">
                <span style="color:#706f6c;">Process CPU (User / Sys)</span><span id="rd-proc-cpu">{{ number_format($m['process']['cpu_user_total_ms'], 2) }} / {{ number_format($m['process']['cpu_sys_total_ms'], 2) }} ms</span>
                <span style="color:#706f6c;">{{ $m['process']['concurrency_label'] }}</span><span>{{ $m['process']['concurrency_units'] }}</span>
                <span style="color:#706f6c;">Context Switches (Vol / Invol)</span><span id="rd-ctx">{{ $m['process']['voluntary_ctx_switches'] }} / {{ $m['process']['involuntary_ctx_switches'] }}</span>
                <span style="color:#706f6c;">Page Faults (Minor / Major)</span><span id="rd-faults">{{ $m['process']['minor_page_faults'] }} / {{ $m['process']['major_page_faults'] }}</span>
            </div>
        </div>
        <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:14px;">
            <div style="font-size:12px;font-weight:600;margin-bottom:8px;">HTTP Response Headers (/metrics)</div>
            <div id="rd-headers" style="display:grid;grid-template-columns:1fr auto;gap:6px;font-family:ui-monospace,monospace;font-size:11px;color:#706f6c;">
                <span>Loading headers...</span>
            </div>
        </div>
    </div>

    <div style="border:1px solid #e3e3e0;background:#fff;border-radius:8px;padding:18px;margin-top:12px;">
        <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px;">
            <div>
                <div style="font-size:14px;font-weight:600;">Inline Multi-Run Benchmark</div>
                <div style="font-size:12px;color:#706f6c;">Standardized DB + CPU + JSON workload across all 3 frameworks</div>
            </div>
            <div style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:8px;font-size:12px;">
                <div><div style="font-size:11px;color:#706f6c;margin-bottom:2px;">Runs</div><select id="rd-runs" style="border:1px solid #e3e3e0;border-radius:4px;padding:4px 8px;"><option value="10">10</option><option value="25">25</option><option value="50">50</option></select></div>
                <div><div style="font-size:11px;color:#706f6c;margin-bottom:2px;">Mode</div><select id="rd-mode" style="border:1px solid #e3e3e0;border-radius:4px;padding:4px 8px;"><option value="sequential">Sequential</option><option value="parallel">Parallel</option></select></div>
                <div><div style="font-size:11px;color:#706f6c;margin-bottom:2px;">Items</div><input id="rd-items" type="number" min="1" max="2000" value="200" style="width:72px;border:1px solid #e3e3e0;border-radius:4px;padding:4px 8px;"></div>
                <div><div style="font-size:11px;color:#706f6c;margin-bottom:2px;">Work</div><input id="rd-work" type="number" min="0" max="200000" value="5000" style="width:84px;border:1px solid #e3e3e0;border-radius:4px;padding:4px 8px;"></div>
                <button type="button" id="rd-run-bench" style="background:#1b1b18;color:#fff;border:none;border-radius:4px;padding:6px 14px;cursor:pointer;font-weight:500;">Run Benchmark</button>
            </div>
        </div>
        <div id="rd-bench-out" style="display:none;margin-top:14px;border-top:1px solid #e3e3e0;padding-top:14px;">
            <div id="rd-bench-stats" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:10px;font-family:ui-monospace,monospace;font-size:12px;"></div>
            <div id="rd-bench-bars" style="display:flex;align-items:flex-end;gap:3px;height:48px;background:#f8f8f6;border-radius:4px;padding:6px;margin-top:10px;"></div>
            <div id="rd-bench-foot" style="font-family:ui-monospace,monospace;font-size:11px;color:#706f6c;margin-top:8px;"></div>
        </div>
    </div>
</section>
<script>
(function () {
    if (typeof performance !== 'undefined') {
        const nav = performance.getEntriesByType('navigation')[0];
        if (nav) {
            const ttfb = Math.round((nav.responseStart - nav.requestStart) * 100) / 100;
            const domInt = Math.round(nav.domInteractive * 100) / 100;
            const load = Math.round((nav.loadEventEnd || nav.responseEnd) * 100) / 100;
            const kb = Math.round((nav.transferSize / 1024) * 100) / 100;
            document.getElementById('rd-ttfb').textContent = ttfb.toFixed(2) + ' ms';
            document.getElementById('rd-nav-detail').textContent = 'DOM: ' + domInt + 'ms · Load: ' + load + 'ms · ' + kb + 'KB';
        }
    }

    function applySnapshot(d) {
        document.getElementById('rd-pid').textContent = 'PID ' + d.runtime.pid + ' · up ' + d.runtime.uptime_sec + 's';
        document.getElementById('rd-server').textContent = d.request.duration_ms.toFixed(3) + ' ms';
        document.getElementById('rd-cpu-split').textContent = 'CPU: ' + d.request.cpu_total_ms.toFixed(3) + ' ms (u:' + d.request.cpu_user_ms.toFixed(2) + ' / s:' + d.request.cpu_sys_ms.toFixed(2) + ')';
        document.getElementById('rd-rss').textContent = d.memory.rss_mb.toFixed(2) + ' MB';
        document.getElementById('rd-mem-detail').textContent = 'Heap: ' + d.memory.heap_mb.toFixed(2) + 'MB · ' + d.runtime.allocator + ' · GC: ' + d.memory.gc_cycles;
        document.getElementById('rd-db').textContent = d.database.connected ? d.database.ping_ms.toFixed(2) + ' ms' : 'Offline';
        document.getElementById('rd-db-detail').textContent = d.database.connected ? 'users count: ' + d.database.user_count : (d.database.error || 'Connection failed');
        document.getElementById('rd-proc-cpu').textContent = d.process.cpu_user_total_ms.toFixed(2) + ' / ' + d.process.cpu_sys_total_ms.toFixed(2) + ' ms';
        document.getElementById('rd-ctx').textContent = d.process.voluntary_ctx_switches + ' / ' + d.process.involuntary_ctx_switches;
        document.getElementById('rd-faults').textContent = d.process.minor_page_faults + ' / ' + d.process.major_page_faults;
    }

    async function fetchMetrics() {
        const btn = document.getElementById('rd-refresh');
        btn.disabled = true;
        try {
            const res = await fetch('/metrics');
            if (res.ok) {
                const keys = ['server-timing', 'x-runtime-name', 'x-request-time-ms', 'x-memory-rss-mb', 'x-memory-heap-mb', 'x-cpu-time-ms'];
                const hdrEl = document.getElementById('rd-headers');
                hdrEl.innerHTML = keys.map(function (k) {
                    const v = res.headers.get(k) || '—';
                    return '<span style="color:#706f6c;">' + k + '</span><span style="color:#1b1b18;text-align:right;">' + v + '</span>';
                }).join('');
                applySnapshot(await res.json());
            }
        } finally {
            btn.disabled = false;
        }
    }

    document.getElementById('rd-refresh').addEventListener('click', fetchMetrics);
    let timer = null;
    document.getElementById('rd-auto').addEventListener('change', function () {
        if (this.checked) {
            timer = setInterval(fetchMetrics, 2000);
        } else if (timer) {
            clearInterval(timer);
            timer = null;
        }
    });
    fetchMetrics();

    document.getElementById('rd-run-bench').addEventListener('click', async function () {
        const btn = this;
        const runs = Number(document.getElementById('rd-runs').value);
        const mode = document.getElementById('rd-mode').value;
        const items = Number(document.getElementById('rd-items').value);
        const work = Number(document.getElementById('rd-work').value);
        btn.disabled = true;
        btn.textContent = 'Running...';
        const latencies = [];
        const results = [];
        const wallStart = performance.now();

        try {
            const one = async () => {
                const t0 = performance.now();
                const res = await fetch('/api/benchmark?items=' + items + '&work=' + work);
                const d = await res.json();
                latencies.push(performance.now() - t0);
                results.push(d);
            };
            if (mode === 'parallel') {
                await Promise.all(Array.from({ length: runs }, one));
            } else {
                for (let i = 0; i < runs; i++) await one();
            }
            const wallMs = performance.now() - wallStart;
            const sorted = latencies.slice().sort(function (a, b) { return a - b; });
            const avg = function (arr) { return arr.reduce(function (a, b) { return a + b; }, 0) / arr.length; };
            const pct = function (p) { return sorted[Math.min(sorted.length - 1, Math.floor((p / 100) * sorted.length))]; };
            const rps = (runs / wallMs) * 1000;
            const srvAvg = avg(results.map(function (r) { return r.request.duration_ms; }));
            const dbAvg = avg(results.map(function (r) { return r.workload.db_ms; }));
            const cmpAvg = avg(results.map(function (r) { return r.workload.compute_ms; }));
            const cpuAvg = avg(results.map(function (r) { return r.request.cpu_total_ms; }));
            const peakRss = Math.max.apply(null, results.map(function (r) { return r.memory.rss_mb; }));
            const maxLat = Math.max.apply(null, latencies.concat([1]));

            document.getElementById('rd-bench-out').style.display = 'block';
            document.getElementById('rd-bench-stats').innerHTML = [
                ['Throughput', rps.toFixed(1) + ' req/s'],
                ['Client Avg', avg(latencies).toFixed(2) + ' ms'],
                ['P50 / P95', pct(50).toFixed(2) + ' / ' + pct(95).toFixed(2) + ' ms'],
                ['Server Avg', srvAvg.toFixed(3) + ' ms'],
                ['DB / Compute', dbAvg.toFixed(2) + ' / ' + cmpAvg.toFixed(2) + ' ms'],
                ['Peak RSS', peakRss.toFixed(2) + ' MB']
            ].map(function (pair) {
                return '<div><div style="font-size:10px;color:#706f6c;">' + pair[0] + '</div><div style="font-weight:600;">' + pair[1] + '</div></div>';
            }).join('');

            document.getElementById('rd-bench-bars').innerHTML = latencies.map(function (l, i) {
                const h = Math.max(10, Math.round((l / maxLat) * 100));
                return '<div title="Run ' + (i + 1) + ': ' + l.toFixed(2) + 'ms" style="flex:1;height:' + h + '%;background:rgba(27,27,24,0.85);border-radius:2px 2px 0 0;"></div>';
            }).join('');

            document.getElementById('rd-bench-foot').textContent =
                'Checksum: ' + results[0].workload.checksum + ' · Min: ' + sorted[0].toFixed(2) + 'ms · Max: ' + sorted[sorted.length - 1].toFixed(2) + 'ms · Avg CPU: ' + cpuAvg.toFixed(3) + 'ms';
            applySnapshot(results[results.length - 1]);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Run Benchmark';
        }
    });
})();
</script>
