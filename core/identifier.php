
<?php
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

$scheme = $https ? 'https://' : 'http://';

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$scriptDir = rtrim(
    str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')),
    '/'
);

$baseUrl = $scheme . $host . ($scriptDir === '' ? '/' : $scriptDir . '/');

if (!defined('BASE_URL')) {
    define('BASE_URL', $baseUrl);
}
