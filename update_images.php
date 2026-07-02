<?php
// Direct MySQL connection
$host = '127.0.0.1';
$db = 'pijatjogja';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die('❌ Connection failed: ' . $conn->connect_error);

echo "✅ Connected to database\n\n";

// 1. Update Banners
echo "📸 Updating Banners...\n";
$sql = "UPDATE banners SET 
  image = 'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=1200&h=600&fit=crop',
  title = 'Pijat Profesional Berkualitas Premium',
  subtitle = 'Nikmati pengalaman relaksasi terbaik di rumah Anda'
WHERE id = 1";
$conn->query($sql);

$sql = "UPDATE banners SET 
  image = 'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=1200&h=600&fit=crop',
  title = 'Terapis Bersertifikat & Profesional',
  subtitle = 'Pengalaman 10+ tahun dalam industri wellness'
WHERE id = 2";
$conn->query($sql);
echo "✅ Banners updated!\n";

// 2. Update Services with images
echo "\n📸 Updating Services with premium images...\n";
$serviceImages = [
    [1, 'https://images.unsplash.com/photo-1544161515-81aae3ff8d23?w=500&h=500&fit=crop'],
    [2, 'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&h=500&fit=crop'],
    [3, 'https://images.unsplash.com/photo-1599447488558-d436edac77e2?w=500&h=500&fit=crop'],
    [4, 'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=500&h=500&fit=crop'],
    [5, 'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=500&h=500&fit=crop'],
    [6, 'https://images.unsplash.com/photo-1552882657-8e5e3c0c6b0f?w=500&h=500&fit=crop'],
    [7, 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=500&h=500&fit=crop'],
    [8, 'https://images.unsplash.com/photo-1624587462726-0a8bd8efcc2f?w=500&h=500&fit=crop']
];

foreach ($serviceImages as [$id, $image]) {
    $image = $conn->real_escape_string($image);
    $sql = "UPDATE services SET image = '$image' WHERE id = $id";
    $conn->query($sql);
    echo "  ✓ Service $id\n";
}
echo "✅ Services updated!\n";

// 3. Clear and add gallery images
echo "\n📸 Adding Premium Gallery Images...\n";
$conn->query("TRUNCATE TABLE gallery");

$galleryImages = [
    'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1544161515-81aae3ff8d23?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1599447488558-d436edac77e2?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1552882657-8e5e3c0c6b0f?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1624587462726-0a8bd8efcc2f?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1600268549195-acffa23d5c44?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=500&h=500&fit=crop',
    'https://images.unsplash.com/photo-1506761925832-d72e08a3ac5c?w=500&h=500&fit=crop',
];

foreach ($galleryImages as $idx => $image) {
    $image = $conn->real_escape_string($image);
    $now = date('Y-m-d H:i:s');
    $sql = "INSERT INTO gallery (title, image, is_active, created_at, updated_at) 
            VALUES ('Gallery Image " . ($idx + 1) . "', '$image', 1, '$now', '$now')";
    $conn->query($sql);
    echo "  ✓ Gallery " . ($idx + 1) . "\n";
}
echo "✅ Gallery updated! (" . count($galleryImages) . " images)\n";

// 4. Update testimonials with better content
echo "\n💬 Updating Testimonials...\n";
$testimonials = [
    [1, 'Paket Premium Pijat Tradisional', 'Pelayanan luar biasa! Terapis profesional dan sangat ramah. Sudah 5x booking, semua puas.', 'Budi Santoso', 5],
    [2, 'Pijat Refleksi Kaki', 'Kaki saya yang pegal jadi rileks. Harga terjangkau untuk kualitas premium. Recommended!', 'Siti Nurhaliza', 5],
    [3, 'Totok Wajah Premium', 'Wajah terasa segar dan glowing setelah totok. Terapis tahu banget caranya. Akan booking lagi.', 'Dina Wijaya', 5],
    [4, 'Pijat Lulur Tradisional', 'Pengalaman spa premium di rumah sendiri. Aromaterapi bagus, suasana tenang. Top banget!', 'Yoga Pratama', 5],
    [5, 'Couple Massage Romantis', 'Liburan jadi lebih special. Terapis profesional, paket couple yang lengkap. Boleh booking lagi kan?', 'Rini & Rinto', 5],
    [6, 'Pijat untuk Ibu Hamil', 'Aman dan nyaman untuk ibu hamil. Terapis berpengalaman, sangat perhatian. Terima kasih!', 'Mega Putri', 5],
];

foreach ($testimonials as [$id, $service, $comment, $name, $rating]) {
    $service = $conn->real_escape_string($service);
    $comment = $conn->real_escape_string($comment);
    $name = $conn->real_escape_string($name);
    $sql = "UPDATE testimonials SET 
      service_name = '$service',
      comment = '$comment',
      customer_name = '$name',
      rating = $rating
    WHERE id = $id";
    $conn->query($sql);
    echo "  ✓ Testimonial $id\n";
}
echo "✅ Testimonials updated!\n";

echo "\n✨ Premium design database update COMPLETE!\n";
echo "🎨 Refresh browser untuk melihat hasilnya!\n";
$conn->close();
?>
