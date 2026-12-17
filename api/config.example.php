<?php
// Copy this file to config.php and fill in your values.
// NEVER commit config.php to version control.

return [
    'db_host'     => 'localhost',
    'db_name'     => 'mut_taucher',
    'db_user'     => 'root',
    'db_pass'     => '',

    // Generate with: php setup.php <your-password>
    'admin_hash'  => '',

    // Random string, at least 32 characters
    'jwt_secret'  => 'CHANGE_ME_TO_A_RANDOM_SECRET_STRING',

    // Therapist email for notifications
    'therapist_email' => 'psych.praxis.fricke@gmail.com',
    'therapist_name'  => 'Mut-Taucher Praxis',

    // Site URL for email links
    'site_url'    => 'https://example.com',

    // SMTP (used for local dev with Mailpit)
    'smtp_host'       => '',
    'smtp_port'       => 587,
    'smtp_user'       => '',
    'smtp_pass'       => '',
    'smtp_from_email' => 'psych.praxis.fricke@gmail.com',
    'smtp_from_name'  => 'Mut-Taucher Praxis',

    // Brevo HTTP API (used on production when SMTP ports are blocked)
    // If set, emails are sent via Brevo API instead of SMTP
    'brevo_api_key'   => '',

    // Stripe
    'stripe_secret_key'       => '',
    'stripe_publishable_key'  => '',
    'stripe_webhook_secret'   => '',

    // PayPal
    'paypal_client_id'     => '',
    'paypal_client_secret' => '',
    'paypal_sandbox'       => true, // set to false for production

    // Bank transfer details (shown to clients choosing Überweisung)
    'bank_account_holder' => '',
    'bank_iban'           => '',
    'bank_bic'            => '',
    'bank_name'           => '',
];
