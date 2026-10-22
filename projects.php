<?php
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/project-card.php';
require_once __DIR__ . '/includes/projects.php';

$seo = [
    'title' => 'Projects | DJM Apps Laboratory',
    'description' => 'Projects area of DJM Apps Laboratory for tracking deployed apps, stack details, and environment metadata.',
    'canonical' => 'https://djm-apps.com/projects.php',
    'path' => '/projects.php',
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
<?php render_layout_start('projects', 'Projects', 'Everything currently deployed on the DJM Apps server.'); ?>
            <section class="projects-section" aria-label="Deployed projects">
                <div class="projects-grid">
<?php render_project_cards($projects); ?>
                </div>
            </section>
<?php render_layout_end(); ?>
</body>
</html>
