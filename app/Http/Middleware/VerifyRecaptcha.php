<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class VerifyRecaptcha
{
    public function handle(Request $request, Closure $next): Response
    {
        // Skip if reCAPTCHA is disabled
        if (!config('recaptcha.enabled')) {
            return $next($request);
        }

        // Skip for GET requests
        if ($request->isMethod('GET')) {
            return $next($request);
        }

        $recaptchaToken = $request->input('g-recaptcha-response');

        if (!$recaptchaToken) {
            return back()->withErrors([
                'recaptcha' => 'Please complete the reCAPTCHA verification.'
            ])->withInput();
        }

        // Verify with Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('recaptcha.secret_key'),
            'response' => $recaptchaToken,
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        // Check score (0.0 = bot, 1.0 = human)
        if (!$result['success'] || $result['score'] < 0.5) {
            return back()->withErrors([
                'recaptcha' => 'reCAPTCHA verification failed. Please try again.'
            ])->withInput();
        }

        return $next($request);
    }
}
