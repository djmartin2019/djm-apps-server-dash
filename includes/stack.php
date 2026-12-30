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
                'projects' => ['sentinel', 'gh-resolver', 'factoryflow', 'daveylash', 'parallax', 'wish-club'],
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
                'projects' => ['sentinel', 'gh-resolver', 'daveylash', 'parallax', 'wish-club'],
                'description' => 'UI for Sentinel\'s observability dashboard, GH Resolver\'s cache inspector, Daveylash\'s TV and phone screens, Parallax, and Wish Club.',
            ],
            [
                'name' => 'Next.js',
                'logo' => "$simple/nextdotjs/ffffff",
                'projects' => ['sentinel', 'parallax', 'wish-club'],
                'description' => 'Powers the Sentinel dashboard, the Parallax reading experience, and all of Wish Club, with server-rendered views throughout.',
            ],
            [
                'name' => 'Vite',
                'logo' => "$devicon/vitejs/vitejs-original.svg",
                'projects' => ['gh-resolver', 'factoryflow', 'daveylash'],
                'description' => 'Fast dev server and production bundler for GH Resolver\'s frontend, the FactoryFlow static build, and Daveylash\'s game client.',
            ],
            [
                'name' => 'Tailwind CSS',
                'logo' => "$devicon/tailwindcss/tailwindcss-original.svg",
                'projects' => ['sentinel', 'parallax', 'wish-club'],
                'description' => 'Utility-first styling for the Sentinel dashboard, Parallax, and Wish Club.',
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
                'projects' => ['dashboard', 'pokevote', 'davey-maps', 'sentinel', 'gh-resolver', 'daveylash', 'parallax', 'wish-club'],
                'description' => 'Runs each app in its own isolated container, so deployments behave the same on every VPS.',
            ],
            [
                'name' => 'Nginx',
                'logo' => "$simple/nginx/009639",
                'projects' => ['gh-resolver'],
                'description' => 'Serves GH Resolver\'s built frontend inside its container.',
            ],
            [
                'name' => 'Apache',
                'logo' => "$devicon/apache/apache-original.svg",
                'projects' => ['server', 'dashboard', 'factoryflow'],
                'description' => 'The front door for every app: virtual hosts, TLS, and reverse proxying, plus FactoryFlow\'s static hosting.',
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
