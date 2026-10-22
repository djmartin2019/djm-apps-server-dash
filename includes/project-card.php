<?php

if (!function_exists('render_project_cards')) {
    function render_project_cards(array $projects): void
    {
        $e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        if (empty($projects)) {
            echo '<article class="card project-card placeholder-card"><h3>Projects coming soon</h3></article>';
            return;
        }

        foreach ($projects as $project) {
            $host = (string)(parse_url($project['url'], PHP_URL_HOST) ?? $project['url']);
            ?>
                    <a class="project-card-link" href="<?= $e($project['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <article class="card project-card">
                            <div class="project-media">
                                <img
                                    class="project-image"
                                    src="<?= $e($project['image']) ?>"
                                    alt=""
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='/assets/djm-apps.png';"
                                >
                            </div>
                            <div class="project-body">
                                <h3><?= $e($project['name']) ?></h3>
                                <p><?= $e($project['description']) ?></p>
                            </div>
                            <footer class="project-footer">
                                <span class="project-host"><?= $e($host) ?></span>
                                <svg class="project-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            </footer>
                        </article>
                    </a>
<?php
        }
    }
}
