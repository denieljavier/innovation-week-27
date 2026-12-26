<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/helpers.php';

$environment = getenv('APP_ENV') ?: 'production';
$debug = getenv('APP_DEBUG') === '1' && $environment !== 'production';
error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($requestPath === '/health') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    http_response_code(200);
    echo json_encode(['status' => 'ok'], JSON_UNESCAPED_SLASHES);
    return;
}

if ($requestPath !== '/') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(404);
    echo json_encode(['error' => 'not found'], JSON_UNESCAPED_SLASHES);
    return;
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

$competitions = require dirname(__DIR__, 2) . '/config/competitions.php';
$registrationForms = require dirname(__DIR__, 2) . '/config/registration_forms.php';
$photoWalkGuidelines = require dirname(__DIR__, 2) . '/config/photowalk_guidelines.php';
$competitionCards = [];

foreach ($competitions as $name => $description) {
    $form = $registrationForms[$name] ?? [];
    $competition = [
        'name' => $name,
        'description' => $description,
        'formUrl' => google_form_url($form['form_url'] ?? null),
        'embedUrl' => google_form_embed_url($form['embed_url'] ?? null),
    ];
    $competitionCards[] = $competition;
    if ($name === 'PhotoWalk') {
        $photoWalk = $competition;
    }
}
$photoWalk ??= null;

require dirname(__DIR__) . '/views/layouts/main.php';
