<?php
$lat = -6.185462;
$lng = 106.815154;
$url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=$lat&lon=$lng&zoom=18&addressdetails=1";
$opts = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: TamanJajanPLN/1.0\r\n"
    ]
];
$context = stream_context_create($opts);
$result = file_get_contents($url, false, $context);
print_r(json_decode($result, true));
