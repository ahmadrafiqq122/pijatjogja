<?php
$host = '127.0.0.1';
$db = 'pijatjogja';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die('❌ Connection failed: ' . $conn->connect_error);

echo "📸 Updating to local images...\n\n";

// Local image path
$localImage = '/assets/images/pijat.jpg';

// Update Banners
echo "📸 Updating Banners...\n";
$conn->query("UPDATE banners SET image = '$localImage' WHERE id = 1");
$conn->query("UPDATE banners SET image = '$localImage' WHERE id = 2");
echo "✅ Banners updated!\n";

// Update Services
echo "\n📸 Updating Services...\n";
for ($i = 1; $i <= 8; $i++) {
    $conn->query("UPDATE services SET image = '$localImage' WHERE id = $i");
}
echo "✅ All 8 services updated!\n";

// Update Gallery
echo "\n📸 Updating Gallery...\n";
$conn->query("UPDATE gallery SET image = '$localImage'");
echo "✅ All gallery images updated!\n";

echo "\n✨ Local images successfully set!\n";
echo "🖼️ Image path: /assets/images/pijat.jpg\n";
$conn->close();
?>
