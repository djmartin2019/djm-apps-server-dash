<?php
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/stack.php';

$seo = [
    'title' => 'Infrastructure | DJM Apps Laboratory',
    'description' => 'Infrastructure area of DJM Apps Laboratory showing stack technologies, host tooling, and platform components.',
    'canonical' => 'https://djm-apps.com/infrastructure.php',
    'path' => '/infrastructure.php',
];

$stackProjects = get_stack_projects();
$stack = get_tech_stack();
$e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= render_seo_tags($seo); ?>
    <link rel="stylesheet" href="<?= asset_url('/styles.css') ?>">
</head>
<body>
<?php render_layout_start('infrastructure', 'Infrastructure', 'The tools and services behind each project.'); ?>
            <section class="projects-section" aria-label="Infrastructure tech stack">
                <div class="section-header">
                    <div class="tech-filter" role="group" aria-label="Filter by project">
                        <button type="button" class="tech-filter-btn active" data-filter="all" aria-pressed="true">All <span class="tech-filter-count"><?= count($stack) ?></span></button>
<?php foreach ($stackProjects as $slug => $label): ?>
<?php $count = count(array_filter($stack, static fn (array $t): bool => in_array($slug, $t['projects'], true))); ?>
                        <button type="button" class="tech-filter-btn" data-filter="<?= $e($slug) ?>" aria-pressed="false"><?= $e($label) ?> <span class="tech-filter-count"><?= $count ?></span></button>
<?php endforeach; ?>
                    </div>
                </div>
                <div class="tech-stack-grid">
<?php foreach ($stack as $tech): ?>
                    <article class="card tech-card" data-projects="<?= $e(implode(' ', $tech['projects'])) ?>">
                        <div class="tech-logo">
                            <img class="tech-logo-image" src="<?= $e($tech['logo']) ?>" alt="<?= $e($tech['name']) ?> logo" loading="lazy" decoding="async">
                        </div>
                        <h3><?= $e($tech['name']) ?></h3>
                        <div class="tech-capsules" aria-label="Used by">
<?php foreach ($tech['projects'] as $slug): ?>
                            <span class="tech-capsule"><?= $e($stackProjects[$slug] ?? $slug) ?></span>
<?php endforeach; ?>
                        </div>
                        <p><?= $e($tech['description']) ?></p>
                    </article>
<?php endforeach; ?>
                </div>
            </section>
<?php render_layout_end(); ?>
<script>
(function () {
    const filterBtns = document.querySelectorAll('.tech-filter-btn');
    const techCards = document.querySelectorAll('.tech-card[data-projects]');

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const slug = btn.getAttribute('data-filter');
            filterBtns.forEach((b) => {
                b.classList.toggle('active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            techCards.forEach((card) => {
                const projects = (card.getAttribute('data-projects') || '').split(/\s+/);
                card.classList.toggle('filtered-out', slug !== 'all' && !projects.includes(slug));
            });
        });
    });
})();
</script>
</body>
</html>
