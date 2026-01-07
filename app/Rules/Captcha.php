<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Captcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Skip if reCAPTCHA is disabled
        if (!config('recaptcha.enabled')) {
            return;
        }

        // Verify with Google
        try {
            $response = Http::timeout(5)->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('recaptcha.secret_key'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

            $result = $response->json();

            // Check if verification was successful
            if (!isset($result['success']) || !$result['success']) {
                $fail('reCAPTCHA verification failed. Please try again.');
                return;
            }

            // Check score (v3 only)
            if (isset($result['score']) && $result['score'] < 0.5) {
                $fail('reCAPTCHA score too low. Please try again.');
                return;
            }
            
        } catch (\Exception $e) {
            // Log error but don't block user
            \Log::error('reCAPTCHA verification error: ' . $e->getMessage());
            $fail('reCAPTCHA verification error. Please try again.');
        }
    }
}
