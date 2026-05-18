<?php


return [
    'title' => 'Site Title',
    'description' => "This is site description that we use",
    'logo' => [
        'url' => 'https://purepng.com/public/uploads/thumbnail/google-stadia-logo-hd4.png',
        'width' => "100px", // px, %, em, rem, cm, null
        'height' => null,
        'class' => 'img-fluid'
    ],

    'favicon' => [
        'url' => 'https://purepng.com/public/uploads/thumbnail/google-stadia-logo-hd4.png',
        'size' => '25X25',
    ],

    // company details
    'company_name' => "Our Company",
    'company_country' => "India",
    'company_state' => "Haryana",
    'company_email' => "email@email.com",

    'menus' => [
        [
            'name' => 'Home',
            'link' => '/',
            'order' => 0,
            'style' => 'font-size:20px',
            'class' => 'font-weight-bold'
        ],
        [
            'name' => 'Products',
            'link' => '/products',
            'order' => 1,
            'style' => 'font-size:20px',
            'class' => 'font-weight-bold'
        ],
        [
            'name' => 'About Us',
            'link' => '/chart',
            'order' => 3,
            'style' => 'font-size:20px',
            'class' => 'font-weight-bold'
        ],
        [
            'name' => 'Contact Us',
            'link' => '/contact-us',
            'order' => 4,
            'style' => 'font-size:20px',
            'class' => 'font-weight-bold'
        ],
        [
            'name' => 'Services',
            'link' => '/services',
            'order' => 2,
            'style' => 'font-size:20px',
            'class' => 'font-weight-bold'
        ],

    ]
];
