<?php

return [
    'storage_disk' => env('AETHER_THEME_STORAGE_DISK', 'local'),

    'brand' => [
        'name' => 'Aether',
        'product' => 'AetherCP',
        'tagline' => 'Power Your Ragnarok Online Server with Aether.',
        'description' => 'Build, customize, and manage your Ragnarok Online server with powerful control panel solutions and professionally designed themes.',
        'support_email' => 'support@aethercp.example',
    ],

    'features' => [
        [
            'title' => 'Modern Ragnarok Control Panel',
            'description' => 'Built around AetherCP for fast server administration, player account workflows, WoE schedules, and real-time realm diagnostics.',
            'icon' => 'terminal',
            'tag' => 'Core Platform',
        ],
        [
            'title' => 'Customizable Themes',
            'description' => 'Modular Blade and CSS architecture lets server owners adapt color palettes, hero banners, and navigation without rewriting core logic.',
            'icon' => 'palette',
            'tag' => 'Flexible UI',
        ],
        [
            'title' => 'Responsive Layouts',
            'description' => 'Every theme is engineered mobile-first so players can register, check rankings, and browse patch notes seamlessly on any screen.',
            'icon' => 'devices',
            'tag' => 'Mobile Ready',
        ],
        [
            'title' => 'User-Friendly Administration',
            'description' => 'Clean, structured workflows replace legacy control panels with clear permissions, audit-friendly actions, and zero clutter.',
            'icon' => 'sliders',
            'tag' => 'Admin UX',
        ],
        [
            'title' => 'Theme Customization',
            'description' => 'Configure branding tokens, server rate cards, WoE timers, and homepage sections directly from clean configuration presets.',
            'icon' => 'layers',
            'tag' => 'Visual Control',
        ],
        [
            'title' => 'Continuous Improvements',
            'description' => 'Regular compatibility updates for new Ragnarok episodes, security hardening, and performance refinements across AetherCP and themes.',
            'icon' => 'sparkles',
            'tag' => 'Maintained',
        ],
    ],

    'themes' => [
        [
            'slug' => 'aether-core',
            'name' => 'Aether Core',
            'tier' => 'free',
            'tier_label' => 'Free',
            'price' => 'Free',
            'category' => 'Starter / Renewal',
            'version' => 'v1.4.0',
            'aethercp_support' => 'AetherCP 2.x+',
            'image' => 'images/themes/aether-core.jpg',
            'description' => 'Clean dark starter theme featuring live player count pills, server rate cards, and streamlined account onboarding.',
            'highlights' => [
                'Zero-cost starter layout ready for rapid server launches',
                'Live server status & EXP/Drop rate summary cards',
                'Clean responsive navigation and dark charcoal surface palette',
            ],
        ],
        [
            'slug' => 'valhalla-minimal',
            'name' => 'Valhalla Minimal',
            'tier' => 'free',
            'tier_label' => 'Free',
            'price' => 'Free',
            'category' => 'Community / Pre-Renewal',
            'version' => 'v1.2.1',
            'aethercp_support' => 'AetherCP 2.x+',
            'image' => 'images/themes/valhalla-minimal.jpg',
            'description' => 'Lightweight community portal with a crisp Valkyrie hero split, War of Emperium schedule grid, and patch announcement feed.',
            'highlights' => [
                'Dedicated WoE schedule grid & server info badges',
                'Fast-loading announcement and patch-note list layout',
                'Ideal for classic & pre-renewal community servers',
            ],
        ],
        [
            'slug' => 'midgard-obsidian',
            'name' => 'Midgard Obsidian',
            'tier' => 'premium',
            'tier_label' => 'Premium',
            'price' => '$49',
            'category' => 'Flagship / Guild & WoE',
            'version' => 'v2.1.0',
            'aethercp_support' => 'AetherCP 2.2+',
            'image' => 'images/themes/midgard-obsidian.jpg',
            'description' => 'Flagship obsidian edition with purple-gold siege aesthetics, War of Emperium guild leaderboard, and castle ownership tracking.',
            'highlights' => [
                'Built-in War of Emperium guild & castle rankings UI',
                'Telemetry strip for online players, rates, episode, and uptime',
                'Includes lifetime updates for AetherCP 2.x and setup guide',
            ],
        ],
        [
            'slug' => 'celestial-sanctum',
            'name' => 'Celestial Sanctum',
            'tier' => 'premium',
            'tier_label' => 'Premium',
            'price' => '$69',
            'category' => 'Renewal / SaaS Suite',
            'version' => 'v2.0.3',
            'aethercp_support' => 'AetherCP 2.2+',
            'image' => 'images/themes/celestial-sanctum.jpg',
            'description' => 'Luminous sapphire-violet theme built for high-population Renewal servers with dual player/guild ranking widgets and store showcase.',
            'highlights' => [
                'Glassmorphic server info cards & dual ranking panels',
                'Pre-styled player store, wiki, and patch client landing blocks',
                'Priority update channel & modular section presets',
            ],
        ],
    ],
];
