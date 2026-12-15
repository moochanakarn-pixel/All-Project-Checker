<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/manifest+json; charset=utf-8');

$ab          = getAssetBase();          // '' หรือ '../' ถ้าอยู่ใน subfolder
$stationName = trim((string)CURRENT_COMPUTER_NAME);

echo json_encode([
    'name'             => 'Serve Display' . ($stationName ? ' — ' . $stationName : ''),
    'short_name'       => $stationName ?: 'เสิร์ฟ',
    'description'      => 'หน้าจอสำหรับพนักงานเสิร์ฟ',
    'start_url'        => 'waiter_display.php',
    'display'          => 'standalone',
    'background_color' => '#edf5ff',
    'theme_color'      => '#0a3a70',
    'orientation'      => 'any',
    'icons'            => [
        ['src' => $ab . 'icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $ab . 'icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
