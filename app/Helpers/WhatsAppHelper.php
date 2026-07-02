<?php

namespace App\Helpers;

class WhatsAppHelper
{
    /**
     * Generate WhatsApp message link
     */
    public static function link($message = '', $phone = null)
    {
        $phone = $phone ?? env('WHATSAPP_NUMBER', '6281234567890');
        $message = $message ?: env('WHATSAPP_MESSAGE', 'Halo, saya ingin melakukan booking.');
        
        // Clean phone number (remove non-numeric)
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if needed
        if (strlen($phone) == 10) {
            $phone = '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) !== '62' && strlen($phone) < 12) {
            $phone = '62' . $phone;
        }
        
        // Encode message
        $encoded_message = urlencode($message);
        
        return "https://wa.me/{$phone}?text={$encoded_message}";
    }

    /**
     * Generate WhatsApp button HTML
     */
    public static function button($text = 'Hubungi Kami', $message = '', $class = '', $phone = null)
    {
        $url = self::link($message, $phone);
        $class = $class ? "class='{$class}'" : "";
        
        return "<a href='{$url}' target='_blank' rel='noopener noreferrer' {$class}>{$text}</a>";
    }

    /**
     * Generate floating WhatsApp button for mobile
     */
    public static function floatingButton($phone = null)
    {
        $url = self::link('', $phone);
        
        return <<<HTML
<a href="{$url}" class="whatsapp-floating-btn" target="_blank" rel="noopener noreferrer" title="Chat dengan kami di WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.946 1.196c-1.505.897-2.578 2.31-2.846 3.861-.268 1.551.213 3.14 1.43 4.357 1.326 1.326 3.037 2.05 4.765 2.05h.005c1.728 0 3.439-.724 4.765-2.05 1.217-1.216 1.698-2.805 1.43-4.357-.268-1.551-1.341-2.964-2.846-3.861a9.869 9.869 0 00-4.757-1.196zM12 0C5.383 0 0 5.383 0 12s5.383 12 12 12 12-5.383 12-12S18.617 0 12 0z"/>
    </svg>
</a>
HTML;
    }

    /**
     * Generate WhatsApp message with service details
     */
    public static function bookingMessage($service = '', $area = '', $date = '')
    {
        $brand = env('BRAND_NAME', 'Heritage Massage');
        $message = "Halo {$brand}, saya ingin booking pijat";
        
        if ($service) {
            $message .= " {$service}";
        }
        
        if ($area) {
            $message .= " di area {$area}";
        }
        
        if ($date) {
            $message .= " untuk {$date}";
        }
        
        $message .= ". Berapa biayanya?";
        
        return $message;
    }
}
