<?php
/**
 * HireSwipe — Ready-to-Run Local Configuration
 * Automatically detects the folder name so CSS/JS/links work in any htdocs subfolder.
 */
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Hierswipe-main/index.php'));
$baseUrl = preg_replace('#/(auth|employer|job-seeker|setup|shared|api|components)$#', '', rtrim($scriptDir, '/'));
if ($baseUrl === '' || $baseUrl === '.') {
    $baseUrl = '/Hierswipe-main';
}

return [
    'app_name'     => 'HireSwipe',
    'tagline'      => 'Efficient recruitment processes',
    'base_url'     => $baseUrl,
    'timezone'     => 'Australia/Sydney',
    'currency'     => 'AUD',
    'currency_sym' => '$',
    'debug'        => false,
    'db' => [
        'host'     => 'localhost',
        'port'     => 3306,
        'name'     => 'hireswipe_db',
        'user'     => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],
    'uploads' => [
        'base_dir'        => dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads',
        'max_image_size'  => 1 * 1024 * 1024,
        'max_cv_size'     => 5 * 1024 * 1024,
        'max_ticket_size' => 5 * 1024 * 1024,
        'max_tickets'     => 5,
    ],
    'pagination' => ['per_page' => 10],
    'features' => [
        'test_otp_mode'        => true,
        'trial_days'           => 14,
        'jitsi_base_url'       => 'https://meet.jit.si/',
        'google_client_id'     => '',
        'google_client_secret' => '',
    ],
    'plans' => [
        'monthly' => [
            'label'       => 'Monthly',
            'price'       => 29,
            'period_text' => 'per month',
            'duration'    => '+1 month',
            'badge'       => '',
            'features'    => [
                'Unlimited job & candidate swipes',
                'Unlimited job postings & applications',
                'Automatic Jitsi video interview rooms',
                'Full search & candidate invitations',
                'Cancel or change plan anytime',
            ],
        ],
        'quarterly' => [
            'label'       => 'Quarterly',
            'price'       => 75,
            'period_text' => 'per 3 months',
            'duration'    => '+3 months',
            'badge'       => 'Popular',
            'features'    => [
                'Everything in Monthly',
                'Save ~14% vs monthly billing',
                'Priority interview room links',
                'Full notification preferences',
                'Both Employer & Job Seeker roles included',
            ],
        ],
        'yearly' => [
            'label'       => 'Yearly',
            'price'       => 199,
            'period_text' => 'per year',
            'duration'    => '+1 year',
            'badge'       => 'Best Value',
            'features'    => [
                'Everything in Quarterly',
                'Save ~43% vs monthly billing',
                'Annual hiring & job search access',
                'Both Employer & Job Seeker roles included',
                'Early access to Phase 2 features',
            ],
        ],
    ],
];
