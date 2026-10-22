<?php
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/projects.php';
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/project-card.php';

$seo = [
    'title' => 'DJM Apps Laboratory | Server Dashboard',
    'description' => 'Entry dashboard for DJM Apps Laboratory with live server health, deployed projects, and infrastructure visibility.',
    'canonical' => 'https://djm-apps.com/',
    'path' => '/',
];

$projects = get_deployed_projects();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= render_seo_tags($seo); ?>
    <link rel="stylesheet" href="<?= asset_url('/styles.css') ?>">
</head>
<body>
<?php render_layout_start('dashboard', 'Server Dashboard', 'Live health of the VPS that hosts every DJM Apps project.'); ?>
            <section class="stats-grid" aria-label="Server health">
                <article class="card stat-card" id="tile-cpu">
                    <header class="stat-header">
                        <p class="stat-label">CPU load</p>
                        <span class="badge" data-badge>—</span>
                    </header>
                    <p class="stat-value"><span data-value>--</span><span class="stat-unit">1 min</span></p>
                    <p class="stat-meta" data-meta>5 min -- · 15 min --</p>
                    <div class="sparkline" data-sparkline aria-label="CPU load over the last few minutes" role="img">
                        <p class="sparkline-empty">Collecting samples…</p>
                    </div>
                </article>

                <article class="card stat-card" id="tile-memory">
                    <header class="stat-header">
                        <p class="stat-label">Memory</p>
                        <span class="badge" data-badge>—</span>
                    </header>
                    <p class="stat-value"><span data-value>--</span><span class="stat-unit">used</span></p>
                    <p class="stat-meta" data-meta>-- of --</p>
                    <div class="sparkline" data-sparkline aria-label="Memory usage over the last few minutes" role="img">
                        <p class="sparkline-empty">Collecting samples…</p>
                    </div>
                </article>

                <article class="card stat-card" id="tile-disk">
                    <header class="stat-header">
                        <p class="stat-label">Disk</p>
                        <span class="badge" data-badge>—</span>
                    </header>
                    <p class="stat-value"><span data-value>--</span><span class="stat-unit">used</span></p>
                    <p class="stat-meta" data-meta>-- of --</p>
                    <div class="meter-wrap">
                        <div class="meter" role="meter" aria-label="Disk usage" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                            <div class="meter-fill" data-meter></div>
                        </div>
                        <div class="meter-scale" aria-hidden="true"><span>0%</span><span data-free>-- free</span><span>100%</span></div>
                    </div>
                </article>

                <article class="card stat-card" id="tile-uptime">
                    <header class="stat-header">
                        <p class="stat-label">Uptime</p>
                        <span class="badge" data-badge>—</span>
                    </header>
                    <p class="stat-value"><span data-value>--</span></p>
                    <p class="stat-meta" data-meta>Since --</p>
                    <dl class="stat-facts">
                        <div><dt>Cores</dt><dd data-cores>--</dd></div>
                        <div><dt>Load / core</dt><dd data-per-core>--</dd></div>
                    </dl>
                </article>
            </section>

            <section class="projects-section" aria-labelledby="projects-heading">
                <div class="section-header">
                    <h2 id="projects-heading">Deployed projects</h2>
                    <a class="section-link" href="/projects.php">View all</a>
                </div>
                <div class="projects-grid">
<?php render_project_cards($projects); ?>
                </div>
            </section>
<?php render_layout_end(); ?>
<script src="<?= asset_url('/assets/dashboard.js') ?>"></script>
</body>
</html>
