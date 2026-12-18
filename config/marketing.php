<?php

return [
    // How many campaign emails go out each minute. Shared hosting usually allows 100 to 500 an hour,
    // so keep this low unless your email provider allows more.
    'per_minute' => (int) env('MARKETING_PER_MINUTE', 5),

    // Optional: the name of a second mailer in config/mail.php, for example a Brevo or Mailgun SMTP account.
    // Leave empty to use the normal mail settings.
    'mailer' => env('MARKETING_MAILER'),

    // A secret that lets a web address start the sender, for hosts without Terminal. Leave empty to turn that off.
    'cron_token' => env('MARKETING_CRON_TOKEN'),
];