<?php

namespace App\Rules;

use App\Helpers\RecapthcaHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ReCaptcha implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Ambil IP address user
        $ip = request()->ip();
        
        // Verifikasi menggunakan helper
        if (!ReCaptchaHelper::verify($value, $ip)) {
            $fail('Verifikasi reCAPTCHA gagal. Silakan coba lagi.');
        }
    }
}
