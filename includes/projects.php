<?php

if (!function_exists('normalize_project_image_url')) {
    function normalize_project_image_url(string $candidate, string $baseUrl): string
    {
        if ($candidate === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $candidate)) {
            return $candidate;
        }

        $parsed = parse_url($baseUrl);
        if (!is_array($parsed) || empty($parsed['scheme']) || empty($parsed['host'])) {
            return $candidate;
        }

        $origin = $parsed['scheme'] . '://' . $parsed['host'];
        if (isset($parsed['port'])) {
            $origin .= ':' . $parsed['port'];
        }

        if (str_starts_with($candidate, '/')) {
            return $origin . $candidate;
        }

        $path = $parsed['path'] ?? '/';
        $dir = rtrim(str_replace('\\', '/', dirname($path)), '/');
        if ($dir === '.') {
            $dir = '';
        }

        return $origin . ($dir ? $dir . '/' : '/') . ltrim($candidate, '/');
    }
}

if (!function_exists('resolve_project_preview_image')) {
    function resolve_project_preview_image(string $projectUrl, string $fallbackPath = '/assets/djm-apps.png'): string
    {
        static $cache = [];
        if (isset($cache[$projectUrl])) {
            return $cache[$projectUrl];
        }

        // Fetching each site on every page load is slow, so keep results for an hour.
        $cacheFile = sys_get_temp_dir() . '/djm-preview-' . md5($projectUrl) . '.txt';
        if (is_readable($cacheFile) && filemtime($cacheFile) > time() - 3600) {
            return $cache[$projectUrl] = (string)file_get_contents($cacheFile);
        }

        $html = '';

        if (function_exists('curl_init')) {
            $ch = @curl_init();
            if ($ch !== false) {
                curl_setopt_array($ch, [
                    CURLOPT_URL => $projectUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 3,
                    CURLOPT_CONNECTTIMEOUT => 2,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_MAXREDIRS => 3,
                    CURLOPT_USERAGENT => 'DJMAppsDashboard/1.0',
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_SSL_VERIFYHOST => 2,
                ]);
                $response = @curl_exec($ch);
                if (is_string($response)) {
                    $html = $response;
                }
                @curl_close($ch);
            }
        } else {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 3,
                    'follow_location' => 1,
                    'user_agent' => 'DJMAppsDashboard/1.0',
                ],
            ]);
            $response = @file_get_contents($projectUrl, false, $context);
            if (is_string($response)) {
                $html = $response;
            }
        }

        if ($html !== '') {
            $patterns = [
                '/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i',
                '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i',
                '/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\']([^"\']+)["\']/i',
                '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+name=["\']twitter:image["\']/i',
            ];

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $html, $matches) === 1 && !empty($matches[1])) {
                    $resolved = normalize_project_image_url(trim($matches[1]), $projectUrl);
                    if ($resolved !== '') {
                        $cache[$projectUrl] = $resolved;
                        @file_put_contents($cacheFile, $resolved);
                        return $resolved;
                    }
                }
            }
        }

        $cache[$projectUrl] = $fallbackPath;
        @file_put_contents($cacheFile, $fallbackPath);
        return $cache[$projectUrl];
    }
}

if (!function_exists('get_deployed_projects')) {
    function get_deployed_projects(): array
    {
        $projects = [
            [
                'name' => 'PokeVote - Vote for Your Favorite Pokemon',
                'description' => 'Choose between two Pokemon, cast your vote, and help shape live rankings using PokeAPI data.',
                'url' => 'https://pokevote.djm-apps.com',
                'image' => '/assets/previews/pokevote.png',
            ],
            [
                'name' => 'Davey Maps',
                'description' => 'Explore maps and locations with Davey Maps.',
                'url' => 'https://davey-maps.djm-apps.com',
                'image' => '/assets/previews/davey-maps.png',
            ],
            [
                'name' => 'Sentinel — Observability Platform',
                'description' => 'Distributed observability for uptime, API health, VPS metrics, and incident tracking across self-hosted infrastructure.',
                'url' => 'https://sentinel.djm-apps.com',
            ],
            [
                'name' => 'GH Resolver — HTTP Edge Cache Lab',
                'description' => 'A small HTTP caching edge in front of a GitHub API origin, with a React UI to look up public profiles and experiment with cache hits, TTL, and stale-while-refresh.',
                'url' => 'https://githublookup.djm-apps.com',
                'image' => '/assets/previews/gh-resolver.png',
            ],
            [
                'name' => 'FactoryFlow — Manufacturing Intelligence',
                'description' => 'An interactive 3D factory driven by a 30-day synthetic simulation, with work orders, dispatch, quality, material shortages, and bottleneck analytics computed from an event log.',
                'url' => 'https://factoryflow.djm-apps.com',
            ],
            [
                'name' => 'Birdbrain — Bird Species Identifier',
                'description' => 'Identify bird species from photos. BirdBrain Voyager covers 1,535 combined species; CUB models cover 200 North American species.',
                'url' => 'https://birdbrain.djm-apps.com',
                'image' => '/assets/previews/birdbrain.png',
            ],
            [
                'name' => 'Davey Cooks — Good Food, Made at Home',
                'description' => 'A personal cooking journal: recipes made at home, what worked, what didn\'t, and what I\'ll do differently next time.',
                'url' => 'https://davey-cooks.djm-apps.com',
            ],
            [
                'name' => 'Daveylash — Party Game',
                'description' => 'Silly questions, sillier answers. A party game for one TV and everybody\'s phones.',
                'url' => 'https://daveylash.djm-apps.com',
            ],
            [
                'name' => 'Parallax — Perspective Without the Noise',
                'description' => 'Understand political issues in 60 seconds, then investigate the original evidence as deeply as you want.',
                'url' => 'https://parallax.djm-apps.com',
            ],
            [
                'name' => 'Wish Club — Wishlists for Easy Gift-Giving',
                'description' => 'Add the things you\'d love to your wishlist, share it with friends and family, and take the guesswork out of gift-giving.',
                'url' => 'https://wish-club.djm-apps.com',
            ],
        ];

        foreach ($projects as &$project) {
            // A local 'image' wins; otherwise use the site's own og:image.
            $project['image'] ??= resolve_project_preview_image($project['url']);
        }
        unset($project);

        return $projects;
    }
}
