<?php

return [
    'plans' => [
        'current' => 'free',
        'free' => [
            'name' => 'Free Plan',
            'badge' => 'FREE PLAN',
            'price' => '$0',
            'period' => 'forever',
            'description' => 'Everything you need to track products, categories, and stock movements.',
            'features' => [
                'Unlimited products & categories',
                'Real-time stock entry & exit ledger',
                'Low-stock & out-of-stock alerts',
                'Inventory analytics dashboard',
                'Single workspace management',
            ],
        ],
        'pro' => [
            'name' => 'Pro Plan',
            'badge' => 'COMING SOON',
            'coming_soon' => true,
            'price' => '$29',
            'period' => 'per month',
            'description' => 'Built for growing teams, multi-warehouse operations, and automated forecasting.',
            'features' => [
                'Advanced Analytics & demand forecasting',
                'Exportable PDF & scheduled reports',
                'Multiple Warehouses & transfers',
                'Team Management & role permissions',
                'Advanced Stock Alerts (email & webhooks)',
                'Priority SLA & audit exports',
            ],
        ],
    ],
];
