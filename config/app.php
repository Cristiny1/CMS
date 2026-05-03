<?php

$appUrl = getenv('APP_URL') ?: '';
$vercelUrl = getenv('VERCEL_URL') ?: '';

if ($appUrl === '' && $vercelUrl !== '') {
    $appUrl = 'https://' . $vercelUrl;
}

$appUrl = rtrim($appUrl !== '' ? $appUrl : 'http://localhost/CMS1', '/');

return [
    'name' => 'CMS1',
    'base_url' => $appUrl,
    'uploads_url' => $appUrl . '/uploads',
    'uploads_path' => dirname(__DIR__) . '/uploads',
    'per_page' => 6,
    'session_name' => 'CMS1',
];
