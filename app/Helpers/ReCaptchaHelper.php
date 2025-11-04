<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class ReCaptchaHelper
{
    /**
     * Verifikasi reCAPTCHA response
     * 
     * @param string $response (g-recaptcha-response dari form)
     * @param string|null $ip (IP address user)
     * @return bool
     */
    public static function verify($response, $ip = null)
    {
        // Jika response kosong, langsung return false
        if (empty($response)) {
            return false;
        }

        // Ambil secret key dari config
        $secretKey = config('services.recaptcha.secret_key');

        // Kirim request ke Google API
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        
        $data = [
            'secret' => $secretKey,
            'response' => $response,
        ];

        // Tambahkan IP jika ada
        if ($ip) {
            $data['remoteip'] = $ip;
        }

        try {
            // Menggunakan Laravel HTTP Client (Laravel 7+)
            $result = Http::asForm()->post($url, $data);
            
            // Parse JSON response
            $resultData = $result->json();
            
            // Return true jika success
            return isset($resultData['success']) && $resultData['success'] === true;
            
        } catch (\Exception $e) {
            // Jika ada error (network, timeout, dll), return false
            \Log::error('reCAPTCHA verification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate HTML untuk reCAPTCHA widget
     * 
     * @return string
     */
    public static function render()
    {
        $siteKey = config('services.recaptcha.site_key');
        
        return '<div class="g-recaptcha" data-sitekey="' . $siteKey . '"></div>';
    }

    /**
     * Generate script tag untuk load reCAPTCHA JS
     * 
     * @return string
     */
    public static function script()
    {
        return '<script src="https://www.google.com/recaptcha/api.js" async defer></script>';
    }
}