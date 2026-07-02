<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get placeholder image
     */
    public static function placeholder($width = 300, $height = 300, $text = 'No Image')
    {
        return "https://via.placeholder.com/{$width}x{$height}?text=" . urlencode($text);
    }

    /**
     * Generate responsive image tag with WebP
     */
    public static function responsiveImage($imagePath, $alt = '', $class = '')
    {
        $webpPath = preg_replace('/\.\w+$/', '.webp', $imagePath);
        
        $html = "<picture>";
        $html .= "<source srcset='{$webpPath}' type='image/webp'>";
        $html .= "<source srcset='{$imagePath}' type='image/jpeg'>";
        $html .= "<img src='{$imagePath}' alt='{$alt}' class='{$class}' loading='lazy'>";
        $html .= "</picture>";
        
        return $html;
    }

    /**
     * Hero image with preload (NO lazy loading for LCP optimization)
     * @param string $imagePath Image path
     * @param string $alt Alt text
     * @param array $options width, height, class, sizes
     * @return string HTML img tag
     */
    public static function heroImage($imagePath, $alt = '', $options = [])
    {
        $class = $options['class'] ?? '';
        $width = $options['width'] ?? '';
        $height = $options['height'] ?? '';
        $sizes = $options['sizes'] ?? '100vw';

        // Generate srcset for responsive images
        $srcset = self::generateSrcSet($imagePath);
        
        $width_attr = $width ? "width=\"{$width}\"" : '';
        $height_attr = $height ? "height=\"{$height}\"" : '';

        // Track for preload headers
        if (!isset($GLOBALS['hero_images_preload'])) {
            $GLOBALS['hero_images_preload'] = [];
        }
        $GLOBALS['hero_images_preload'][] = self::getWebpVersion($imagePath);

        return <<<HTML
<img 
    src="{$imagePath}"
    srcset="{$srcset}"
    sizes="{$sizes}"
    alt="{$alt}"
    class="{$class}"
    loading="eager"
    fetchpriority="high"
    {$width_attr}
    {$height_attr}
/>
HTML;
    }

    /**
     * Regular image with lazy loading
     * @param string $imagePath Image path
     * @param string $alt Alt text
     * @param array $options class, width, height, sizes
     * @return string HTML img tag
     */
    public static function lazyImage($imagePath, $alt = '', $options = [])
    {
        $class = $options['class'] ?? '';
        $width = $options['width'] ?? '';
        $height = $options['height'] ?? '';
        $sizes = $options['sizes'] ?? '100vw';

        $srcset = self::generateSrcSet($imagePath);
        
        $width_attr = $width ? "width=\"{$width}\"" : '';
        $height_attr = $height ? "height=\"{$height}\"" : '';

        return <<<HTML
<img 
    src="{$imagePath}"
    srcset="{$srcset}"
    sizes="{$sizes}"
    alt="{$alt}"
    class="{$class}"
    loading="lazy"
    decoding="async"
    {$width_attr}
    {$height_attr}
/>
HTML;
    }

    /**
     * Generate srcset with responsive sizes
     */
    private static function generateSrcSet($imagePath)
    {
        $pathInfo = pathinfo($imagePath);
        $dir = $pathInfo['dirname'];
        $name = $pathInfo['filename'];
        
        $sizes = [
            '320w',
            '480w',
            '768w',
            '1024w',
            '1440w'
        ];

        $srcset_parts = [];
        foreach ($sizes as $size) {
            $webp = self::getWebpVersion("{$dir}/{$name}-{$size}.webp");
            $srcset_parts[] = "{$webp} {$size}";
        }

        // Add original full-size
        $webp_full = self::getWebpVersion($imagePath);
        $srcset_parts[] = "{$webp_full} 2048w";

        return implode(', ', $srcset_parts);
    }

    /**
     * Get WebP version if exists, otherwise return original
     */
    private static function getWebpVersion($imagePath)
    {
        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $imagePath);
        
        // Check if file exists in public folder
        $public_path = FCPATH . ltrim($webpPath, '/');
        if (file_exists($public_path)) {
            return $webpPath;
        }
        
        return $imagePath;
    }

    /**
     * Get image URL from path
     */
    public static function url($path)
    {
        return base_url("public/uploads/{$path}");
    }

    /**
     * Get preload link for hero images (for <head> section)
     */
    public static function getPreloadLinks()
    {
        $images = $GLOBALS['hero_images_preload'] ?? [];
        $html = '';
        
        foreach (array_unique($images) as $image) {
            $html .= '<link rel="preload" as="image" href="' . htmlspecialchars($image) . '" type="image/webp">' . "\n";
        }
        
        return $html;
    }

    /**
     * Compress and optimize image
     */
    public static function optimize($source, $destination, $maxWidth = 1200, $maxHeight = 1200)
    {
        // This would integrate with image library like ImageMagick
        // For now, just copy the file
        return copy($source, $destination);
    }
}
