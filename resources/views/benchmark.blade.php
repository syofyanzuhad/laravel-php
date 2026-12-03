<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resource &amp; Workload Benchmark — Laravel PHP</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; background: #FDFDFC; color: #1b1b18; margin: 0; padding: 24px; }
        .wrap { max-width: 896px; margin: 0 auto; }
        .row { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .card { background: #fff; border: 1px solid #e3e3e0; border-radius: 8px; padding: 20px; margin-top: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-top: 20px; }
        .stat { background: #fff; border: 1px solid #e3e3e0; border-radius: 8px; padding: 16px; }
        .label { font-size: 12px; color: #706f6c; }
        .val { font-family: ui-monospace, monospace; font-size: 20px; font-weight: 600; margin-top: 4px; }
        input { border: 1px solid #e3e3e0; border-radius: 4px; padding: 6px 10px; font-size: 14px; }
        button.primary { background: #1b1b18; color: #fff; border: none; border-radius: 4px; padding: 8px 18px; font-size: 14px; cursor: pointer; }
        a.btn { border: 1px solid #1b1b18; color: #1b1b18; border-radius: 4px; padding: 6px 12px; font-size: 14px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="row">
            <div>
                <h1 style="margin:0;font-size:24px;font-weight:600;">Resource &amp; Workload Benchmark</h1>
                <p style="margin:4px 0 0;font-size:14px;color:#706f6c;">Laravel PHP {{ $laravelVersion }} — standardized DB + CPU + JSON payload</p>
            </div>
            <a href="/" class="btn">Back Home</a>
        </div>

        <div class="card">
            <div style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:16px;">
                <div>
                    <div class="label" style="margin-bottom:4px;">JSON Items (1-2000)</div>
                    <input id="bm-items" type="number" min="1" max="2000" value="200" style="width:140px;">
                </div>
                <div>
                    <div class="label" style="margin-bottom:4px;">Compute Iterations (0-200000)</div>
                    <input id="bm-work" type="number" min="0" max="200000" value="5000" style="width:170px;">
                </div>
                <button id="bm-run" type="button" class="primary">Run Benchmark</button>
            </div>
        </div>

        <div id="bm-results" style="display:none;">
            <div class="grid">
                <div class="stat"><div class="label">Server Duration</div><div id="r-server" class="val">—</div></div>
                <div class="stat"><div class="label">Round-Trip (Client)</div><div id="r-client" class="val">—</div></div>
                <div class="stat"><div class="label">RSS / Heap</div><div id="r-mem" class="val">—</div></div>
                <div class="stat"><div class="label">CPU Time (User+Sys)</div><div id="r-cpu" class="val">—</div></div>
            </div>
            <div class="card">
                <div class="label">Workload Summary</div>
                <div id="r-summary" style="font-family:ui-monospace,monospace;font-size:12px;margin-top:6px;"></div>
            </div>
        </div>
    </div>

    @include('partials.metrics-bar')

    <script>
        document.getElementById('bm-run').addEventListener('click', async function () {
            const btn = this;
            const items = document.getElementById('bm-items').value;
            const work = document.getElementById('bm-work').value;
            btn.disabled = true;
            btn.textContent = 'Running...';
            const t0 = performance.now();
            try {
                const res = await fetch('/api/benchmark?items=' + encodeURIComponent(items) + '&work=' + encodeURIComponent(work));
                const d = await res.json();
                const clientMs = Math.round((performance.now() - t0) * 100) / 100;
                document.getElementById('bm-results').style.display = 'block';
                document.getElementById('r-server').textContent = d.request.duration_ms.toFixed(3) + ' ms';
                document.getElementById('r-client').textContent = clientMs.toFixed(2) + ' ms';
                document.getElementById('r-mem').textContent = d.memory.rss_mb.toFixed(2) + ' / ' + d.memory.heap_mb.toFixed(2) + ' MB';
                document.getElementById('r-cpu').textContent = d.request.cpu_total_ms.toFixed(3) + ' ms';
                document.getElementById('r-summary').textContent =
                    'Runtime: ' + d.runtime.framework + ' (' + d.runtime.language_version + ') | DB OK: ' + d.workload.db_ok +
                    ' | Users: ' + d.workload.user_count + ' | Checksum: ' + d.workload.checksum +
                    ' | ' + d.process.concurrency_label + ': ' + d.process.concurrency_units;
            } finally {
                btn.disabled = false;
                btn.textContent = 'Run Benchmark';
            }
        });
    </script>
</body>
</html>
