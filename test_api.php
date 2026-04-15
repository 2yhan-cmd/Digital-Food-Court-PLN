<?php
namespace App\Http\Controllers;
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    \Illuminate\Http\Request::create('/api/reverse-geocode', 'GET', ['lat' => -6.185462, 'lng' => 106.815154])
);
echo $response->getContent();
