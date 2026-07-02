<?php
require 'vendor/autoload.php';

// Simple helper to show URLs
function base_url($path = '') {
    return 'http://localhost:8080/' . ltrim($path, '/');
}

$conn = new mysqli('127.0.0.1', 'root', '', 'pijatjogja');
$result = $conn->query('SELECT id, image FROM banners');

echo "✅ IMAGE URL TEST\n\n";
echo "Database Images:\n";
while ($row = $result->fetch_assoc()) {
    $url = base_url($row['image']);
    echo "Banner {$row['id']}: {$row['image']}\n";
    echo "  → Full URL: $url\n";
}

echo "\n📁 File Check:\n";
echo "File exists: " . (file_exists('public/images/pijat.jpg') ? '✓ YES' : '✗ NO') . "\n";
echo "File size: " . filesize('public/images/pijat.jpg') . " bytes\n";

$conn->close();
?>
