<?php
// Run: php tests/env_test.php  (exits non-zero on failure)
$root = dirname(__DIR__);
$envFile = $root . '/.env';
$hadEnv = file_exists($envFile);
if ($hadEnv) rename($envFile, $envFile . '.bak');
file_put_contents($envFile, "PAYPAL_CLIENT_ID=test-id\nPAYPAL_CLIENT_SECRET=\"test-secret\"\nPAYPAL_SANDBOX=false\n# comment\nJWT_SECRET=abc\n");
putenv('JWT_SECRET=from-real-env');

$fail = 0;
$check = function ($label, $ok) use (&$fail) { echo ($ok ? "PASS " : "FAIL ") . $label . PHP_EOL; if (!$ok) $fail++; };

try {
    $config = require $root . '/payment/config.php';
    $check('client_id read from .env', $config['client_id'] === 'test-id');
    $check('quoted secret is unquoted', $config['client_secret'] === 'test-secret');
    $check('sandbox=false parsed as bool', $config['sandbox'] === false);
    $check('real env var wins over .env', env('JWT_SECRET') === 'from-real-env');
    $check('missing key returns default', env('NOT_SET', 'd') === 'd');
    $check('no PayPal key left in source', !preg_match('/["\']client_secret["\']\s*=>\s*["\'][A-Za-z0-9_-]{20,}/', file_get_contents($root . '/payment/config.php')));
} finally {
    unlink($envFile);
    if ($hadEnv) rename($envFile . '.bak', $envFile);
}
exit($fail ? 1 : 0);
