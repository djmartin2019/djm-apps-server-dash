// Shared page behavior: sidebar toggle, server status, and stats polling.
// Pages that need the raw stats listen for the "stats:update" event on document.
(function () {
    const body = document.body;
    const toggle = document.getElementById('sidebar-toggle');

    function setSidebarOpen(isOpen) {
        body.classList.toggle('sidebar-open', isOpen);
        if (toggle) {
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }

    if (toggle) {
        toggle.addEventListener('click', () => setSidebarOpen(!body.classList.contains('sidebar-open')));
    }

    document.addEventListener('click', (event) => {
        if (body.classList.contains('sidebar-open')
            && !event.target.closest('#sidebar-toggle')
            && !event.target.closest('#sidebar')) {
            setSidebarOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setSidebarOpen(false);
        }
    });

    function setOnline(isOnline) {
        document.querySelectorAll('#server-status-dot, #sidebar-status-dot').forEach((dot) => {
            dot.classList.toggle('offline', !isOnline);
        });
        const text = document.getElementById('server-status-text');
        if (text) {
            text.textContent = isOnline ? 'Online' : 'Offline';
        }
    }

    function renderServerTime(value) {
        const el = document.getElementById('current-time');
        const [datePart, timePart] = String(value).split(' ');
        if (!el || !datePart || !timePart) {
            return;
        }
        el.setAttribute('datetime', `${datePart}T${timePart}`);
        document.getElementById('current-date').textContent = datePart;
        document.getElementById('current-clock').textContent = timePart;
    }

    async function fetchStats() {
        try {
            const response = await fetch('/stats.php', { cache: 'no-store' });
            if (!response.ok) {
                throw new Error(`Unexpected status: ${response.status}`);
            }
            const data = await response.json();
            renderServerTime(data.time);
            setOnline(true);
            document.dispatchEvent(new CustomEvent('stats:update', { detail: data }));
        } catch (error) {
            setOnline(false);
            document.dispatchEvent(new CustomEvent('stats:error'));
            console.error('Failed to fetch status:', error);
        }
    }

    fetchStats();
    setInterval(fetchStats, 5000);
})();
