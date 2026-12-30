<?php

// Projects shown in the Infrastructure filter, in display order.
if (!function_exists('get_stack_projects')) {
    function get_stack_projects(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'pokevote' => 'PokeVote',
            'davey-maps' => 'Davey Maps',
            'sentinel' => 'Sentinel',
            'gh-resolver' => 'GH Resolver',
            'factoryflow' => 'FactoryFlow',
            'birdbrain' => 'Birdbrain',
            'davey-cooks' => 'Davey Cooks',
            'daveylash' => 'Daveylash',
            'parallax' => 'Parallax',
            'wish-club' => 'Wish Club',
            'server' => 'Server',
        ];
    }
}

// Every technology in use, and which projects use it.
if (!function_exists('get_tech_stack')) {
    function get_tech_stack(): array
    {
        $devicon = 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons';
        $simple = 'https://cdn.simpleicons.org';

        return [
            // Languages
            [
                'name' => 'TypeScript',
                'logo' => "$devicon/typescript/typescript-original.svg",
                'projects' => ['sentinel', 'gh-resolver', 'factoryflow', 'birdbrain', 'davey-cooks', 'daveylash', 'parallax', 'wish-club'],
                'description' => 'The default language for my newer apps, from FactoryFlow\'s simulation engine and Sentinel\'s services to Daveylash\'s game server.',
            ],
            [
                'name' => 'Rust',
                'logo' => "$simple/rust/ffffff",
                'projects' => ['davey-maps'],
                'description' => 'Backs Davey Maps\' terrain generation: Perlin noise and heightmaps served over an Axum + Tokio HTTP API.',
            ],
            [
                'name' => 'PHP',
                'logo' => "$devicon/php/php-original.svg",
                'projects' => ['dashboard', 'pokevote'],
                'description' => 'Lightweight server-side rendering for this dashboard and PokeVote, including the live server stats endpoint.',
            ],
            [
                'name' => 'Python',
                'logo' => "$devicon/python/python-original.svg",
                'projects' => ['birdbrain'],
                'description' => 'Trains Birdbrain\'s bird species models and runs its prediction API.',
            ],
            [
                'name' => 'Java',
                'logo' => "$devicon/java/java-original.svg",
                'projects' => ['parallax'],
                'description' => 'The language behind Parallax\'s backend API.',
            ],

            // Frontend
            [
                'name' => 'Three.js',
                'logo' => "$simple/threedotjs/ffffff",
                'projects' => ['davey-maps', 'factoryflow'],
                'description' => 'In-browser 3D: procedural terrain in Davey Maps and the interactive factory floor in FactoryFlow.',
            ],
            [
                'name' => 'React',
                'logo' => "$devicon/react/react-original.svg",
                'projects' => ['sentinel', 'gh-resolver', 'davey-cooks', 'daveylash', 'parallax', 'wish-club'],
                'description' => 'UI for Sentinel\'s observability dashboard, GH Resolver\'s cache inspector, Daveylash\'s TV and phone screens, Davey Cooks, Parallax, and Wish Club.',
            ],
            [
                'name' => 'Svelte',
                'logo' => "$devicon/svelte/svelte-original.svg",
                'projects' => ['birdbrain'],
                'description' => 'Birdbrain\'s photo upload and results UI, built with SvelteKit as a static site.',
            ],
            [
                'name' => 'Next.js',
                'logo' => "$simple/nextdotjs/ffffff",
                'projects' => ['sentinel', 'davey-cooks', 'parallax', 'wish-club'],
                'description' => 'Powers the Sentinel dashboard, Parallax, and Wish Club with server-rendered views, and builds Davey Cooks as a fully static site.',
            ],
            [
                'name' => 'Vite',
                'logo' => "$devicon/vitejs/vitejs-original.svg",
                'projects' => ['gh-resolver', 'factoryflow', 'birdbrain', 'daveylash'],
                'description' => 'Fast dev server and production bundler for the GH Resolver and Birdbrain frontends, the FactoryFlow static build, and Daveylash\'s game client.',
            ],
            [
                'name' => 'Tailwind CSS',
                'logo' => "$devicon/tailwindcss/tailwindcss-original.svg",
                'projects' => ['sentinel', 'davey-cooks', 'parallax', 'wish-club'],
                'description' => 'Utility-first styling for the Sentinel dashboard, Davey Cooks, Parallax, and Wish Club.',
            ],

            // Backend & data
            [
                'name' => 'Node.js',
                'logo' => "$devicon/nodejs/nodejs-original.svg",
                'projects' => ['sentinel', 'gh-resolver', 'daveylash', 'parallax', 'wish-club'],
                'description' => 'Runs Sentinel\'s services, GH Resolver\'s edge and origin servers, Daveylash\'s WebSocket game server, and the Parallax and Wish Club web servers.',
            ],
            [
                'name' => 'Spring Boot',
                'logo' => "$devicon/spring/spring-original.svg",
                'projects' => ['parallax'],
                'description' => 'Serves the Parallax API that the Next.js frontend reads from, backed by PostgreSQL.',
            ],
            [
                'name' => 'FastAPI',
                'logo' => "$devicon/fastapi/fastapi-original.svg",
                'projects' => ['birdbrain'],
                'description' => 'Birdbrain\'s prediction API: takes a bird photo and returns the likely species.',
            ],
            [
                'name' => 'PyTorch',
                'logo' => "$devicon/pytorch/pytorch-original.svg",
                'projects' => ['birdbrain'],
                'description' => 'Trains and runs Birdbrain\'s EfficientNet and ResNet50 image classifiers.',
            ],
            [
                'name' => 'PostgreSQL',
                'logo' => "$devicon/postgresql/postgresql-original.svg",
                'projects' => ['pokevote', 'sentinel', 'parallax', 'wish-club'],
                'description' => 'Relational storage for PokeVote\'s votes and rankings, Sentinel\'s metrics and incidents, Parallax\'s content, and Wish Club\'s accounts and wishlists.',
            ],
            [
                'name' => 'Prisma',
                'logo' => "$simple/prisma/ffffff",
                'projects' => ['sentinel'],
                'description' => 'Type-safe database access and migrations shared across Sentinel\'s services.',
            ],
            [
                'name' => 'Drizzle',
                'logo' => "$simple/drizzle/C5F74F",
                'projects' => ['wish-club'],
                'description' => 'Type-safe queries and schema migrations for Wish Club\'s database.',
            ],

            // Infrastructure
            [
                'name' => 'Docker',
                'logo' => "$devicon/docker/docker-original.svg",
                'projects' => ['dashboard', 'pokevote', 'davey-maps', 'sentinel', 'gh-resolver', 'birdbrain', 'daveylash', 'parallax', 'wish-club'],
                'description' => 'Runs each app in its own isolated container, so deployments behave the same on every VPS.',
            ],
            [
                'name' => 'Nginx',
                'logo' => "$simple/nginx/009639",
                'projects' => ['gh-resolver', 'birdbrain'],
                'description' => 'Serves the built GH Resolver and Birdbrain frontends inside their containers, and proxies Birdbrain\'s API requests.',
            ],
            [
                'name' => 'Apache',
                'logo' => "$devicon/apache/apache-original.svg",
                'projects' => ['server', 'dashboard', 'factoryflow', 'davey-cooks'],
                'description' => 'The front door for every app: virtual hosts, TLS, and reverse proxying, plus static hosting for FactoryFlow and Davey Cooks.',
            ],
            [
                'name' => 'Ubuntu',
                'logo' => "$simple/ubuntu/E95420",
                'projects' => ['server'],
                'description' => 'The VPS host OS, with stable Linux tooling for running and operating every service.',
            ],
        ];
    }
}
