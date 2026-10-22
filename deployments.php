<?php
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/layout.php';

$seo = [
    'title' => 'Deployments | DJM Apps Laboratory',
    'description' => 'Deployments area of DJM Apps Laboratory for release history, deployment status, and rollback planning.',
    'canonical' => 'https://djm-apps.com/deployments.php',
    'path' => '/deployments.php',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= render_seo_tags($seo); ?>
    <link rel="stylesheet" href="<?= asset_url('/styles.css') ?>">
</head>
<body>
<?php render_layout_start('deployments', 'Deployments', 'Release history, deployment status, and rollbacks.'); ?>
            <section class="projects-section" aria-label="Deployments">
                <article class="card placeholder-card">
                    <h3>Coming soon</h3>
                    <p class="page-subtitle">Deploy history and status for each project will show up here.</p>
                </article>
            </section>
<?php render_layout_end(); ?>
</body>
</html>
