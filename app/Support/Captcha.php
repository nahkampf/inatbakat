<?php

namespace App\Support;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\CreateChallengeOptions;
use AltchaOrg\Altcha\Payload;
use AltchaOrg\Altcha\VerifySolutionOptions;
use Illuminate\Support\Facades\Cache;

class Captcha
{
    private const TTL = 1200;

    private static function altcha(): Altcha
    {
        $key = config('app.key');

        return new Altcha(hash_hmac('sha256', 'altcha', $key), hash_hmac('sha256', 'altcha-key', $key));
    }

    public static function challenge(): array
    {
        return self::altcha()->createChallenge(new CreateChallengeOptions(
            algorithm: new Pbkdf2,
            cost: 1000,
            counter: random_int(1000, 3000),
            expiresAt: time() + self::TTL,
        ))->toArray();
    }

    public static function verify(mixed $payload): bool
    {
        if (! is_string($payload) || strlen($payload) > 4096) {
            return false;
        }

        try {
            $parsed = Payload::fromBase64($payload);
            $ok = self::altcha()->verifySolution(new VerifySolutionOptions($parsed, new Pbkdf2))->verified;
        } catch (\Throwable) {
            return false;
        }

        // Each solved challenge is accepted once (the library itself allows replays until expiry).
        return $ok && Cache::add('altcha:'.$parsed->challenge->signature, 1, self::TTL);
    }

    /** Validation rule for the widget's "altcha" form field. */
    public static function rule(): array
    {
        return ['required', function (string $attribute, mixed $value, \Closure $fail) {
            if (! self::verify($value)) {
                $fail('The captcha check failed. Please try again.');
            }
        }];
    }
}
