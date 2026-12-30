<?php

return [
    'name' => env('APP_NAME', 'Dhauladhar Heights Resort'),
    'tagline' => 'Best Luxury Resort in Dharamshala, Himachal Pradesh',
    'phone_primary' => '+91 80915-08200',
    'phone_secondary' => '+91 70188-41900',
    'whatsapp' => '917018841900',
    'email' => env('MAIL_ADMIN_ADDRESS', 'reservation@dhauladharheightsresort.com'),
    'address' => 'Tea Garden Road, Kunal Pathri, Dharamshala, Himachal Pradesh 176217',
    'booking_url' => 'https://asiatech.in/booking_engine/index3?token=NTc3MQ==',
    'site_url' => rtrim(env('APP_URL', 'https://dhauladharheightsresort.com'), '/'),
    'geo' => [
        'lat' => 32.2266,
        'lng' => 76.3144,
    ],
    'social' => [
        'facebook' => 'https://www.facebook.com/dhauladharheightsresort',
        'instagram' => 'https://www.instagram.com/dhauladhar_heights_resort',
        'youtube' => 'https://www.youtube.com/@dhauladharheightsresort',
        'linkedin' => 'https://www.linkedin.com/company/dhauladhar-heights-resort',
    ],
    'google_places' => [
        'api_key' => env('GOOGLE_PLACES_API_KEY', ''),
        'place_id' => env('GOOGLE_PLACE_ID', 'ChIJ6w0XpB3pOT4Ri24yF7v94j8'),
    ],
];
