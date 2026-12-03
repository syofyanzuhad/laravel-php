@php
    $initialMetrics = \App\Support\ResourceMetrics::snapshot();
@endphp
<div id="metrics-bar" style="position:fixed;right:16px;bottom:16px;z-index:50;border-radius:8px;border:1px solid #262626;background:rgba(10,10,10,0.95);color:#f5f5f5;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:12px;box-shadow:0 10px 25px rgba(0,0,0,0.35);backdrop-filter:blur(8px);">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 12px;">
        <div style="display:flex;align-items:center;gap:8px;">
            <span style="display:inline-block;width:8px;height:8px;border-radius:9999px;background:#34d399;"></span>
            <strong style="color:#fff;">{{ $initialMetrics['runtime']['framework'] }}</strong>
            <span style="color:#a3a3a3;">PID <span id="mb-pid">{{ $initialMetrics['runtime']['pid'] }}</span></span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <button type="button" id="mb-refresh" style="border:1px solid #404040;background:transparent;color:#e5e5e5;border-radius:4px;padding:2px 8px;font-size:11px;cursor:pointer;">Refresh</button>
            <a href="/benchmark" style="background:#fff;color:#171717;border-radius:4px;padding:2px 8px;font-size:11px;font-weight:600;text-decoration:none;">Benchmark</a>
            <button type="button" id="mb-toggle" style="border:none;background:transparent;color:#a3a3a3;cursor:pointer;font-size:14px;line-height:1;">−</button>
        </div>
    </div>
    <div id="mb-body" style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;border-top:1px solid #262626;padding:8px 12px;font-size:11px;">
        <div><div style="color:#a3a3a3;">Server</div><div id="mb-server" style="font-weight:600;color:#6ee7b7;">{{ number_format($initialMetrics['request']['duration_ms'], 2) }} ms</div></div>
        <div><div style="color:#a3a3a3;">TTFB</div><div id="mb-ttfb" style="font-weight:600;color:#7dd3fc;">—</div></div>
        <div><div style="color:#a3a3a3;">RSS</div><div id="mb-rss" style="font-weight:600;color:#fcd34d;">{{ number_format($initialMetrics['memory']['rss_mb'], 2) }} MB</div></div>
        <div><div style="color:#a3a3a3;">Heap</div><div id="mb-heap" style="font-weight:600;color:#d8b4fe;">{{ number_format($initialMetrics['memory']['heap_mb'], 2) }} MB</div></div>
        <div><div style="color:#a3a3a3;">CPU</div><div id="mb-cpu" style="font-weight:600;color:#fda4af;">{{ number_format($initialMetrics['request']['cpu_total_ms'], 2) }} ms</div></div>
    </div>
</div>
<script>
(function () {
    if (typeof performance !== 'undefined') {
        const nav = performance.getEntriesByType('navigation')[0];
        if (nav) {
            const ttfb = Math.round((nav.responseStart - nav.requestStart) * 100) / 100;
            const el = document.getElementById('mb-ttfb');
            if (el) el.textContent = ttfb.toFixed(2) + ' ms';
        }
    }
    const toggle = document.getElementById('mb-toggle');
    const body = document.getElementById('mb-body');
    if (toggle && body) {
        toggle.addEventListener('click', function () {
            const hidden = body.style.display === 'none';
            body.style.display = hidden ? 'grid' : 'none';
            toggle.textContent = hidden ? '−' : '+';
        });
    }
    const refresh = document.getElementById('mb-refresh');
    if (refresh) {
        refresh.addEventListener('click', async function () {
            refresh.disabled = true;
            refresh.textContent = '...';
            try {
                const res = await fetch('/metrics');
                if (res.ok) {
                    const d = await res.json();
                    document.getElementById('mb-pid').textContent = d.runtime.pid;
                    document.getElementById('mb-server').textContent = d.request.duration_ms.toFixed(2) + ' ms';
                    document.getElementById('mb-rss').textContent = d.memory.rss_mb.toFixed(2) + ' MB';
                    document.getElementById('mb-heap').textContent = d.memory.heap_mb.toFixed(2) + ' MB';
                    document.getElementById('mb-cpu').textContent = d.request.cpu_total_ms.toFixed(2) + ' ms';
                }
            } finally {
                refresh.disabled = false;
                refresh.textContent = 'Refresh';
            }
        });
    }
})();
</script>
