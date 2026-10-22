// Server-health tiles on the dashboard. Fed by the "stats:update" event from app.js.
(function () {
    const MAX_SAMPLES = 60; // 5 minutes at one sample every 5 seconds
    const STORAGE_KEY = 'djm-dash-history-v1';
    const SVG_NS = 'http://www.w3.org/2000/svg';

    let history = { cpu: [], memory: [] };
    try {
        const saved = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || 'null');
        if (saved && Array.isArray(saved.cpu) && Array.isArray(saved.memory)) {
            history = saved;
        }
    } catch (error) {
        // Storage unavailable; history just starts empty.
    }

    function saveHistory() {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
        } catch (error) {
            // Ignore.
        }
    }

    function pushSample(series, value, time) {
        series.push({ v: value, t: time });
        if (series.length > MAX_SAMPLES) {
            series.splice(0, series.length - MAX_SAMPLES);
        }
    }

    // Severity: 'ok' | 'warn' | 'crit'. Badges always carry a text label, never color alone.
    function severity(ratio) {
        if (ratio >= 0.9) return 'crit';
        if (ratio >= 0.7) return 'warn';
        return 'ok';
    }

    function setBadge(tile, level, labels) {
        const badge = tile.querySelector('[data-badge]');
        badge.className = `badge badge-${level}`;
        badge.textContent = labels[level];
    }

    function formatGb(mb) {
        return `${(mb / 1024).toFixed(1)} GB`;
    }

    function formatUptime(seconds) {
        const days = Math.floor(seconds / 86400);
        const hours = Math.floor((seconds % 86400) / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        if (days > 0) return `${days}d ${hours}h`;
        if (hours > 0) return `${hours}h ${minutes}m`;
        return `${minutes}m`;
    }

    // --- Sparkline -------------------------------------------------------
    // A single-series area chart. The SVG stretches to the box; the hover dot
    // and tooltip are HTML so they stay round and crisp at any width.
    function buildSparkline(container) {
        container.innerHTML = '';
        const plot = document.createElement('div');
        plot.className = 'spark-plot';
        container.appendChild(plot);

        const svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('viewBox', '0 0 100 100');
        svg.setAttribute('preserveAspectRatio', 'none');
        svg.setAttribute('aria-hidden', 'true');

        const gradId = `spark-grad-${container.closest('.stat-card').id}`;
        svg.innerHTML = `
            <defs>
                <linearGradient id="${gradId}" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="var(--accent)" stop-opacity="0.28"/>
                    <stop offset="100%" stop-color="var(--accent)" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <line class="spark-guide" x1="0" x2="100" y1="92" y2="92" vector-effect="non-scaling-stroke"/>
            <path class="spark-area" fill="url(#${gradId})"/>
            <path class="spark-line" vector-effect="non-scaling-stroke"/>
            <line class="spark-crosshair" y1="0" y2="100" vector-effect="non-scaling-stroke"/>
        `;
        plot.appendChild(svg);

        const endDot = document.createElement('span');
        endDot.className = 'spark-dot spark-dot-end';
        const hoverDot = document.createElement('span');
        hoverDot.className = 'spark-dot spark-dot-hover';
        const tooltip = document.createElement('div');
        tooltip.className = 'spark-tooltip';
        tooltip.setAttribute('role', 'tooltip');
        plot.append(endDot, hoverDot, tooltip);

        const state = { points: [], format: String, lo: 0, hi: 1 };

        function xy(index, value) {
            const n = state.points.length;
            const x = n > 1 ? (index / (n - 1)) * 100 : 100;
            // Leave 8% headroom top and bottom so the 2px line never clips.
            const y = 92 - ((value - state.lo) / (state.hi - state.lo)) * 84;
            return [x, y];
        }

        function showHover(clientX) {
            const n = state.points.length;
            if (n < 2) return;
            const rect = plot.getBoundingClientRect();
            const pct = ((clientX - rect.left) / rect.width) * 100;
            let best = 0;
            let bestDist = Infinity;
            state.points.forEach((p, i) => {
                const d = Math.abs(xy(i, p.v)[0] - pct);
                if (d < bestDist) {
                    bestDist = d;
                    best = i;
                }
            });
            const point = state.points[best];
            const [x, y] = xy(best, point.v);
            const crosshair = svg.querySelector('.spark-crosshair');
            crosshair.setAttribute('x1', x);
            crosshair.setAttribute('x2', x);
            container.classList.add('is-hovering');
            hoverDot.style.left = `${x}%`;
            hoverDot.style.top = `${y}%`;
            tooltip.innerHTML = `<strong>${state.format(point.v)}</strong><span>${point.t}</span>`;
            const flip = x > 60;
            tooltip.style.left = flip ? 'auto' : `calc(${x}% + 10px)`;
            tooltip.style.right = flip ? `calc(${100 - x}% + 10px)` : 'auto';
        }

        container.addEventListener('pointermove', (event) => showHover(event.clientX));
        container.addEventListener('pointerdown', (event) => showHover(event.clientX));
        container.addEventListener('pointerleave', () => container.classList.remove('is-hovering'));

        // Auto-scales to the visible samples, but never to a range narrower than
        // minSpan, so tiny jitter doesn't look like a spike.
        return function update(points, minSpan, format) {
            state.points = points;
            state.format = format;
            const values = points.map((p) => p.v);
            let lo = Math.min(...values);
            let hi = Math.max(...values);
            if (hi - lo < minSpan) {
                const mid = (hi + lo) / 2;
                lo = mid - minSpan / 2;
                hi = mid + minSpan / 2;
            }
            if (lo < 0) {
                hi -= lo;
                lo = 0;
            }
            state.lo = lo;
            state.hi = hi;
            if (points.length < 2) return;

            const coords = points.map((p, i) => xy(i, p.v));
            const line = coords.map(([x, y], i) => `${i ? 'L' : 'M'}${x.toFixed(2)},${y.toFixed(2)}`).join(' ');
            svg.querySelector('.spark-line').setAttribute('d', line);
            svg.querySelector('.spark-area').setAttribute('d', `${line} L100,100 L${coords[0][0].toFixed(2)},100 Z`);

            const [ex, ey] = coords[coords.length - 1];
            endDot.style.left = `${ex}%`;
            endDot.style.top = `${ey}%`;
        };
    }

    const sparklines = {};
    function sparkline(tileId) {
        if (!sparklines[tileId]) {
            const container = document.querySelector(`#${tileId} [data-sparkline]`);
            sparklines[tileId] = buildSparkline(container);
        }
        return sparklines[tileId];
    }

    // --- Tiles -----------------------------------------------------------
    function renderCpu(cpu, time) {
        const tile = document.getElementById('tile-cpu');
        const cores = Math.max(cpu.cores || 1, 1);
        tile.querySelector('[data-value]').textContent = cpu.one.toFixed(2);
        tile.querySelector('[data-meta]').textContent = `5 min ${cpu.five.toFixed(2)} · 15 min ${cpu.fifteen.toFixed(2)}`;
        setBadge(tile, severity(cpu.one / cores), { ok: 'Normal', warn: 'Elevated', crit: 'Saturated' });

        pushSample(history.cpu, cpu.one, time);
        sparkline('tile-cpu')(history.cpu, Math.max(cores * 0.1, 0.2), (v) => `Load ${v.toFixed(2)}`);
    }

    function renderMemory(memory, time) {
        const tile = document.getElementById('tile-memory');
        tile.querySelector('[data-value]').textContent = `${memory.percent.toFixed(1)}%`;
        tile.querySelector('[data-meta]').textContent = `${formatGb(memory.used)} of ${formatGb(memory.total)}`;
        setBadge(tile, severity(memory.percent / 100), { ok: 'Healthy', warn: 'High', crit: 'Critical' });

        pushSample(history.memory, memory.percent, time);
        sparkline('tile-memory')(history.memory, 5, (v) => `${v.toFixed(1)}% used`);
    }

    function renderDisk(disk) {
        const tile = document.getElementById('tile-disk');
        const level = severity(disk.percent / 100);
        tile.querySelector('[data-value]').textContent = `${disk.percent.toFixed(1)}%`;
        tile.querySelector('[data-meta]').textContent = `${disk.used} of ${disk.total}`;
        setBadge(tile, level, { ok: 'Healthy', warn: 'High', crit: 'Critical' });

        const meter = tile.querySelector('.meter');
        meter.setAttribute('aria-valuenow', String(disk.percent));
        meter.dataset.level = level;
        tile.querySelector('[data-meter]').style.width = `${Math.min(disk.percent, 100)}%`;
        tile.querySelector('[data-free]').textContent = `${(100 - disk.percent).toFixed(1)}% free`;
    }

    function renderUptime(uptime, cpu, time) {
        const tile = document.getElementById('tile-uptime');
        const cores = Math.max(cpu.cores || 1, 1);
        tile.querySelector('[data-value]').textContent = uptime > 0 ? formatUptime(uptime) : '--';

        const [datePart, timePart] = String(time).split(' ');
        if (uptime > 0 && datePart && timePart) {
            const booted = new Date(new Date(`${datePart}T${timePart}`).getTime() - uptime * 1000);
            const label = booted.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
            tile.querySelector('[data-meta]').textContent = `Since ${label}`;
        }
        setBadge(tile, 'ok', { ok: 'Running' });
        tile.querySelector('[data-cores]').textContent = String(cores);
        tile.querySelector('[data-per-core]').textContent = (cpu.one / cores).toFixed(2);
    }

    document.addEventListener('stats:update', (event) => {
        const data = event.detail;
        const time = String(data.time || '').split(' ')[1] || '';
        renderCpu(data.cpu, time);
        renderMemory(data.memory, time);
        renderDisk(data.disk);
        renderUptime(data.uptime || 0, data.cpu, data.time);
        saveHistory();
    });

    document.addEventListener('stats:error', () => {
        document.querySelectorAll('.stat-card [data-badge]').forEach((badge) => {
            badge.className = 'badge badge-crit';
            badge.textContent = 'No data';
        });
    });
})();
