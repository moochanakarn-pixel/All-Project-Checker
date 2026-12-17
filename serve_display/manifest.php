<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: no-cache');

$ab          = getAssetBase();          // '' หรือ '../' ถ้าอยู่ใน subfolder
$stationName = trim((string)CURRENT_COMPUTER_NAME);

// รับ absolute script path จาก waiter_display.php (?from=/ServeDisplay/S8/waiter_display.php)
$fromParam = isset($_GET['from']) ? (string)$_GET['from'] : '';
// validate: ต้องขึ้นต้นด้วย / และไม่มี ..
if ($fromParam === '' || strpos($fromParam, '..') !== false || $fromParam[0] !== '/') {
    // fallback: ใช้ path ของ manifest.php แทน แล้วแก้ชื่อไฟล์เป็น waiter_display.php
    $fallback   = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/waiter_display.php');
    $fromParam  = rtrim(str_replace('\\', '/', dirname($fallback)), '/') . '/waiter_display.php';
}

$startUrl = $fromParam;
$scopeDir = rtrim(str_replace('\\', '/', dirname($fromParam)), '/') . '/';

echo json_encode([
    'name'             => 'Serve Display' . ($stationName ? ' — ' . $stationName : ''),
    'short_name'       => $stationName ?: 'เสิร์ฟ',
    'description'      => 'หน้าจอสำหรับพนักงานเสิร์ฟ',
    'start_url'        => $startUrl,
    'scope'            => $scopeDir,
    'display'          => 'standalone',
    'background_color' => '#edf5ff',
    'theme_color'      => '#0a3a70',
    'orientation'      => 'any',
    'icons'            => [
        ['src' => $ab . 'icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $ab . 'icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
