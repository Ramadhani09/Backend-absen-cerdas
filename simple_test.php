<?php

// Simple test script for API endpoints

$data = [
    'nis' => '1234567890',
    'password' => 'password123'
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    ],
];

$context  = stream_context_create($options);
$result = file_get_contents('http://127.0.0.1:8000/api/student/login', false, $context);

if ($result === FALSE) {
    echo "Error occurred\n";
} else {
    echo "Response: " . $result . "\n";
}
