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
                'projects' => ['sentinel', 'gh-resolver', 'factoryflow'],
                'description' => 'The default language for my newer apps, from FactoryFlow\'s simulation engine to Sentinel\'s services and dashboard.',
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
                'projects' => ['sentinel', 'gh-resolver'],
                'description' => 'UI for Sentinel\'s observability dashboard and GH Resolver\'s profile lookup and cache inspector.',
            ],
            [
                'name' => 'Next.js',
                'logo' => "$simple/nextdotjs/ffffff",
                'projects' => ['sentinel'],
                'description' => 'Powers the Sentinel dashboard, with server-rendered views over uptime, API health, and incident data.',
            ],
            [
                'name' => 'Vite',
                'logo' => "$devicon/vitejs/vitejs-original.svg",
                'projects' => ['gh-resolver', 'factoryflow'],
                'description' => 'Fast dev server and production bundler for GH Resolver\'s frontend and the FactoryFlow static build.',
            ],
            [
                'name' => 'Tailwind CSS',
                'logo' => "$devicon/tailwindcss/tailwindcss-original.svg",
                'projects' => ['sentinel'],
                'description' => 'Utility-first styling for the Sentinel dashboard.',
            ],

            // Backend & data
            [
                'name' => 'Node.js',
                'logo' => "$devicon/nodejs/nodejs-original.svg",
                'projects' => ['sentinel', 'gh-resolver'],
                'description' => 'Runs Sentinel\'s agent, collector, checker, and API services (gRPC, Express, Socket.IO) and GH Resolver\'s edge and origin servers.',
            ],
            [
                'name' => 'PostgreSQL',
                'logo' => "$devicon/postgresql/postgresql-original.svg",
                'projects' => ['pokevote', 'sentinel'],
                'description' => 'Relational storage for PokeVote\'s votes and rankings and Sentinel\'s metrics, checks, and incidents.',
            ],
            [
                'name' => 'Prisma',
                'logo' => "$simple/prisma/ffffff",
                'projects' => ['sentinel'],
                'description' => 'Type-safe database access and migrations shared across Sentinel\'s services.',
            ],

            // Infrastructure
            [
                'name' => 'Docker',
                'logo' => "$devicon/docker/docker-original.svg",
                'projects' => ['dashboard', 'pokevote', 'davey-maps', 'sentinel', 'gh-resolver'],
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
