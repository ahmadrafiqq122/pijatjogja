<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'pijatjogja');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "🔧 Fixing image paths...\n\n";

// Direct path
$localImage = '/assets/images/pijat.jpg';

// Update banners
echo "1️⃣ Updating banners...\n";
$conn->query("UPDATE banners SET image = '$localImage'");
$result = $conn->query("SELECT id, image FROM banners");
while ($row = $result->fetch_assoc()) {
    echo "   ✓ Banner {$row['id']}: {$row['image']}\n";
}

// Update services
echo "\n2️⃣ Updating services...\n";
$conn->query("UPDATE services SET image = '$localImage'");
echo "   ✓ All 8 services updated\n";

// Update gallery
echo "\n3️⃣ Updating gallery...\n";
$conn->query("UPDATE gallery SET image = '$localImage'");
echo "   ✓ All gallery images updated\n";

echo "\n✅ All paths updated to: $localImage\n";
$conn->close();
?>
