<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

class RecaptchaRule implements Rule
{
    protected string $message = 'reCAPTCHA verification failed.';
    protected float $scoreThreshold;

    public function __construct(float $scoreThreshold = 0.5)
    {
        $this->scoreThreshold = $scoreThreshold;
    }

    public function passes($attribute, $value): bool
    {
        if (empty($value)) {
            $this->message = 'reCAPTCHA token is missing.';
            return false;
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret'),
            'response' => $value,
            'remoteip' => request()->ip(),
        ]);

        $body = $response->json();

        if (!isset($body['success']) || !$body['success']) {
            $this->message = 'reCAPTCHA verification failed.';
            return false;
        }

        // Check for v3 specific data
        if (isset($body['score'])) {
            if ($body['score'] < $this->scoreThreshold) {
                $this->message = 'Suspicious activity detected.';
                return false;
            }
        }

        return true;
    }

    public function message(): string
    {
        return $this->message;
    }
}
