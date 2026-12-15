<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
$csrf = uid();
ob_start();
require dirname(__DIR__, 2) . '/views/layouts/main.php';
$html = ob_get_clean();
requireSafe(str_contains($html, 'id="dashboard"') && !preg_match('/login|logout|https?:\/\//i', $html), 'Unexpected shell.');
preg_match_all('~(?:href|src)="(/assets/[^"]+)"~', $html, $links);
foreach ($links[1] as $path) requireSafe(is_file(dirname(__DIR__, 2) . '/public' . $path), 'Missing asset.');
echo "Dashboard and " . count($links[1]) . " asset paths checked\n";
