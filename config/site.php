<?php

// Single source of truth for contact details used by the footer, quote modal, WhatsApp button and SEO schema.
return [
    'name'          => 'ABog Multitechnology',
    'brand'         => 'ABog Furniture',
    'email'         => env('SITE_EMAIL', 'abogmultitechnology@gmail.com'),
    'phone'         => env('SITE_PHONE', '+2348033159549'),
    'phone_display' => env('SITE_PHONE_DISPLAY', '+234 803 315 9549'),
    'whatsapp'      => env('SITE_WHATSAPP', '2348033159549'), // international format, digits only
    'locations'     => 'Abia & Lagos, Nigeria',
    'founded'       => 1990,

    // First-run admin account, created by AdminUserSeeder when it does not exist yet.
    'admin_name'     => env('ADMIN_NAME', 'Administrator'),
    'admin_email'    => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
];
