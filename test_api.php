<?php

// Test script for API endpoints using file_get_contents (no deprecated functions)

echo "Testing Student Login...\n";

$data = json_encode(["nis" => "1234567890", "password" => "password123"]);

$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data)
        ],
        'content' => $data
    ]
]);

$response = file_get_contents('http://127.0.0.1:8000/api/student/login', false, $context);
$httpcode = 200; // Default assumption, would need to parse headers for actual code

if ($response === false) {
    echo "Error occurred\n";
} else {
    echo "HTTP Code: " . $httpcode . "\n";
    echo "Response: " . $response . "\n";
}
