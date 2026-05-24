<?php
/**
 * PHPMailer Configuration
 * Update these settings with your SMTP credentials
 */

return [
    'smtp' => [
        'host'       => 'smtp.gmail.com',
        'port'       => 587,
        'encryption' => 'tls',
        'username'   => 'your-email@gmail.com',       // Update with your Gmail
        'password'   => 'your-app-password',           // Use Gmail App Password
    ],
    'mail' => [
        'from_email' => 'your-email@gmail.com',        // Sender email
        'from_name'  => 'PL/SQL Documentation',        // Sender name
        'to_email'   => 'abhay.fsd.dev@gmail.com',     // Recipient email
        'to_name'    => 'Abhay Kumar',                 // Recipient name
    ],
];
