<?php

namespace App\Helpers;

class FormHelper
{
    /**
     * Generate CSRF field for forms
     */
    public static function csrfField()
    {
        return csrf_field();
    }

    /**
     * Generate form field with label and validation error
     */
    public static function formField($name, $label, $type = 'text', $value = '', $attributes = [])
    {
        $attributes['class'] = $attributes['class'] ?? 'form-control';
        $attributes['id'] = $attributes['id'] ?? $name;
        $attr_string = self::buildAttributes($attributes);
        
        $html = "<div class='mb-3'>";
        $html .= "<label for='{$name}' class='form-label'>{$label}</label>";
        
        if ($type === 'textarea') {
            $html .= "<textarea name='{$name}' {$attr_string}>{$value}</textarea>";
        } else {
            $html .= "<input type='{$type}' name='{$name}' value='{$value}' {$attr_string}>";
        }
        
        $html .= "</div>";
        return $html;
    }

    /**
     * Build HTML attributes from array
     */
    public static function buildAttributes($attributes)
    {
        $result = [];
        foreach ($attributes as $key => $value) {
            if ($value === true) {
                $result[] = $key;
            } elseif ($value !== false) {
                $result[] = "{$key}=\"{$value}\"";
            }
        }
        return implode(' ', $result);
    }
}
