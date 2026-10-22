<?php

if (!function_exists('nav_icon')) {
    function nav_icon(string $name): string
    {
        $paths = [
            'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
            'projects' => '<path d="M3 7.5 12 3l9 4.5-9 4.5z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/>',
            'deployments' => '<path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M4 21h16"/>',
            'infrastructure' => '<rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="13" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 16.5h.01"/>',
        ];

        return '<svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . ($paths[$name] ?? '') . '</svg>';
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        $file = dirname(__DIR__) . $path;
        return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (!function_exists('render_layout_start')) {
    /**
     * Opens the page shell: sidebar, topbar, and the main content area with a page heading.
     */
    function render_layout_start(string $active, string $title, string $subtitle = ''): void
    {
        $items = [
            'dashboard' => ['/index.php', 'Dashboard'],
            'projects' => ['/projects.php', 'Projects'],
            'deployments' => ['/deployments.php', 'Deployments'],
            'infrastructure' => ['/infrastructure.php', 'Infrastructure'],
        ];
        $e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="sidebar-brand" href="/index.php">
            <span class="brand-mark" aria-hidden="true">
                <svg class="brand-bolt" viewBox="-12 -12 388 636">
                    <defs>
                        <linearGradient id="bolt-fill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2ee6ff"/>
                            <stop offset="100%" stop-color="#1ec8ff"/>
                        </linearGradient>
                    </defs>
                    <path d="M243 2 L250 9 L220 244 L361 254 L105 609 L138 377 L3 366 Z" fill="url(#bolt-fill)" stroke="url(#bolt-fill)" stroke-width="14" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="brand-text">
                <span class="brand-title">DJM Apps</span>
                <span class="brand-subtitle">Laboratory</span>
            </span>
        </a>
        <p class="sidebar-label">Navigation</p>
        <nav class="sidebar-nav" aria-label="Primary navigation">
<?php foreach ($items as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" class="nav-item<?= $key === $active ? ' active' : '' ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>>
                <?= nav_icon($key) ?>
                <span><?= $e($label) ?></span>
            </a>
<?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <span class="status-dot" id="sidebar-status-dot" aria-hidden="true"></span>
            <span class="sidebar-footer-text">djm-apps.com</span>
        </div>
    </aside>

    <div class="main-shell">
        <header class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebar-toggle" type="button" aria-label="Toggle sidebar" aria-controls="sidebar" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <span class="breadcrumb-root">DJM Apps</span>
                    <span class="breadcrumb-sep" aria-hidden="true">/</span>
                    <span class="breadcrumb-current"><?= $e($title) ?></span>
                </nav>
            </div>
            <div class="topbar-right">
                <div class="server-status" role="status">
                    <span class="status-dot" id="server-status-dot" aria-hidden="true"></span>
                    <span id="server-status-text">Connecting</span>
                </div>
                <time class="server-time" id="current-time" datetime="">
                    <span class="server-time-date" id="current-date">----------</span>
                    <span class="server-time-clock" id="current-clock">--:--:--</span>
                </time>
            </div>
        </header>

        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title"><?= $e($title) ?></h1>
<?php if ($subtitle !== ''): ?>
                <p class="page-subtitle"><?= $e($subtitle) ?></p>
<?php endif; ?>
            </div>
<?php
    }
}

if (!function_exists('render_layout_end')) {
    function render_layout_end(): void
    {
        ?>
        </main>
    </div>
</div>
<script src="<?= asset_url('/assets/app.js') ?>"></script>
<?php
    }
}
