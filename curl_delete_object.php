<?php

$id = "ff8081819c5368bb019c65d553fe18de";

$url = "https://api.restful-api.dev/objects/$id";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200 || $httpCode == 204) {
    echo "Object with ID $id was successfully deleted.\n";
} else {
    echo "Failed to delete object. HTTP status code: $httpCode\n";
    echo "Response: $response\n";
}
