<?php

namespace App\Traits;

trait HasSlug
{
    /**
     * Generate URL-friendly slug from string
     */
    public static function generateSlug($string)
    {
        // Convert to lowercase
        $slug = strtolower($string);
        
        // Replace special characters
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        
        // Remove leading/trailing hyphens
        $slug = trim($slug, '-');
        
        return $slug;
    }

    /**
     * Check if slug is unique
     */
    public static function isUniqueSlug($slug, $model, $exceptId = null)
    {
        $query = $model::where('slug', $slug);
        
        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }
        
        return $query->countAllResults() === 0;
    }
}
