<?php

namespace App\Helpers;

class SeoHelper
{
    /**
     * Generate sitemap URL for robots.txt
     */
    public static function generateSitemap()
    {
        return base_url('sitemap.xml');
    }

    /**
     * Generate meta tags for page
     */
    public static function metaTags($title, $description, $keywords = '', $image = '', $url = '')
    {
        $html = "<title>{$title}</title>\n";
        $html .= "<meta name='description' content='{$description}'>\n";
        $html .= "<meta name='keywords' content='{$keywords}'>\n";
        $html .= "<meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
        
        // Open Graph
        $html .= "<meta property='og:title' content='{$title}'>\n";
        $html .= "<meta property='og:description' content='{$description}'>\n";
        $html .= "<meta property='og:type' content='website'>\n";
        if ($image) $html .= "<meta property='og:image' content='{$image}'>\n";
        if ($url) $html .= "<meta property='og:url' content='{$url}'>\n";
        
        // Twitter Card
        $html .= "<meta name='twitter:card' content='summary_large_image'>\n";
        $html .= "<meta name='twitter:title' content='{$title}'>\n";
        $html .= "<meta name='twitter:description' content='{$description}'>\n";
        if ($image) $html .= "<meta name='twitter:image' content='{$image}'>\n";
        
        // Canonical
        if ($url) $html .= "<link rel='canonical' href='{$url}'>\n";
        
        return $html;
    }

    /**
     * Generate LocalBusiness schema
     */
    public static function localBusinessSchema()
    {
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "LocalBusiness",
            "name" => env('BRAND_NAME', 'Kind Massage'),
            "image" => base_url('assets/images/logo.png'),
            "description" => env('BRAND_TAGLINE', 'Pijat Panggilan Profesional'),
            "telephone" => env('BRAND_PHONE', ''),
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => env('BRAND_ADDRESS', ''),
                "addressLocality" => "Yogyakarta",
                "addressRegion" => "DI Yogyakarta",
                "postalCode" => "55000",
                "addressCountry" => "ID"
            ],
            "areaServed" => "Yogyakarta",
            "priceRange" => "$$",
            "url" => base_url(),
            "sameAs" => [
                "https://www.facebook.com/kindmassage",
                "https://www.instagram.com/kindmassage",
                "https://wa.me/" . env('WHATSAPP_NUMBER', '')
            ]
        ];
        
        return '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }

    /**
     * Generate breadcrumb schema
     */
    public static function breadcrumbSchema($breadcrumbs = [])
    {
        $items = [];
        $position = 1;
        
        foreach ($breadcrumbs as $title => $url) {
            $items[] = [
                "@type" => "ListItem",
                "position" => $position++,
                "name" => $title,
                "item" => $url
            ];
        }
        
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => $items
        ];
        
        return '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }

    /**
     * Generate Service schema
     */
    public static function serviceSchema($service)
    {
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "Service",
            "name" => $service['name'] ?? '',
            "description" => $service['description'] ?? '',
            "provider" => [
                "@type" => "LocalBusiness",
                "name" => env('BRAND_NAME', 'Kind Massage'),
                "telephone" => env('BRAND_PHONE', '')
            ],
            "areaServed" => "Yogyakarta"
        ];
        
        return '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
