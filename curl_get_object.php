<?php

$url = "https://api.restful-api.dev/objects/1";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);

if ($response === false) {
    die("Request failed: " . curl_error($ch));
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    die("HTTP Error: " . $httpCode);
}

$data = json_decode($response, true);

if ($data === null) {
    die("Invalid JSON response");
}

print_r($data);
