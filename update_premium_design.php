<?php
// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php';

use CodeIgniter\Database\Config;

// Load config
$config = new Config();
$db = $config->connect();

echo "🎨 Updating database with premium images...\n\n";

// 1. Update Banners with premium images
echo "📸 Updating Banners...\n";
$banners = [
    [
        'id' => 1,
        'title' => 'Pijat Profesional Berkualitas Premium',
        'subtitle' => 'Nikmati pengalaman relaksasi terbaik di rumah Anda',
        'image' => 'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=1200&h=600&fit=crop',
        'url' => '/layanan/traditional-massage',
        'display_order' => 1,
        'is_active' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ],
    [
        'id' => 2,
        'title' => 'Terapis Bersertifikat & Profesional',
        'subtitle' => 'Pengalaman 10+ tahun dalam industri wellness',
        'image' => 'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=1200&h=600&fit=crop',
        'url' => '/tentang-kami',
        'display_order' => 2,
        'is_active' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]
];

foreach ($banners as $banner) {
    $db->table('banners')->where('id', $banner['id'])->update([
        'image' => $banner['image'],
        'title' => $banner['title'],
        'subtitle' => $banner['subtitle'],
        'updated_at' => date('Y-m-d H:i:s')
    ]);
}
echo "✅ Banners updated!\n";

// 2. Update Services with images
echo "\n📸 Updating Services with images...\n";
$serviceImages = [
    1 => 'https://images.unsplash.com/photo-1544161515-81aae3ff8d23?w=500&h=500&fit=crop',
    2 => 'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&h=500&fit=crop',
    3 => 'https://images.unsplash.com/photo-1599447488558-d436edac77e2?w=500&h=500&fit=crop',
    4 => 'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=500&h=500&fit=crop',
    5 => 'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=500&h=500&fit=crop',
    6 => 'https://images.unsplash.com/photo-1552882657-8e5e3c0c6b0f?w=500&h=500&fit=crop',
    7 => 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=500&h=500&fit=crop',
    8 => 'https://images.unsplash.com/photo-1624587462726-0a8bd8efcc2f?w=500&h=500&fit=crop'
];

foreach ($serviceImages as $id => $image) {
    $db->table('services')->where('id', $id)->update([
        'image' => $image,
        'updated_at' => date('Y-m-d H:i:s')
    ]);
}
echo "✅ Services images updated!\n";

// 3. Add gallery images
echo "\n📸 Adding Gallery Images...\n";
$galleryImages = [
    'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1544161515-81aae3ff8d23?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1599447488558-d436edac77e2?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1552882657-8e5e3c0c6b0f?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1624587462726-0a8bd8efcc2f?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1600622519957-8eb50ef4e6ad?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1596178065887-8f180103077c?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1544161515-81aae3ff8d23?w=400&h=400&fit=crop',
    'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400&h=400&fit=crop',
];

// Clear existing gallery
$db->table('gallery')->truncate();

foreach ($galleryImages as $idx => $image) {
    $db->table('gallery')->insert([
        'title' => 'Gallery Image ' . ($idx + 1),
        'image' => $image,
        'is_active' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ]);
}
echo "✅ Gallery images added! (" . count($galleryImages) . " images)\n";

echo "\n✨ Database premium images updated successfully!\n";
?>
