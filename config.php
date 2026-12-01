<?php
/**
 * Database Configuration
 * Update these settings with your database credentials
 */

define('DB_HOST', 'localhost');
define('DB_USER', '');
define('DB_PASS', '');
define('DB_NAME', '');

// Cloudflare Turnstile Configuration
// Get these from https://dash.cloudflare.com/
define('TURNSTILE_SITE_KEY', '0x0000000000000');
define('TURNSTILE_SECRET_KEY', '0x4AAAAAAAAAAAAAAAAAAAAAAAAAAAAA');

// Session configuration
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds

// App settings
define('APP_NAME', 'PTA Chairman Voting System');
define('APP_URL', 'https://localhost/pta-database');
?>
