<?php
declare(strict_types=1);

/* Copy this file to registration-settings.php on the server and edit the values. */
return [
    'smtp' => [
        'host' => 'smtp.hostinger.com',
        'port' => 465,
        'encryption' => 'ssl', // Use 'tls' with port 587 if your mail service requires STARTTLS.
        'username' => 'welcome@your-domain.com',
        'password' => 'REPLACE_WITH_THIS_MAILBOX_PASSWORD',
        'from_email' => 'welcome@your-domain.com',
        'from_name' => 'BLAZE Community',
    ],
    'whatsapp_links' => [
        'RCCG OYO 12' => '',
        'RCCG OYO 22' => '',
        'RCCG OYO 25' => '',
        'Arts & Creativity' => '',
        'Innovation & Tech' => '',
        'Financial Literacy' => '',
        'Real Estate' => '',
        'Trade & Commerce' => '',
        'Technical Trades and Craftsmanship' => '',
        'Research' => '',
        'Agricultural' => '',
    ],
];
