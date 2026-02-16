<?php
declare(strict_types=1);

namespace App\Shopify;

final class HmacValidator
{
    public static function validate(string $rawBody, string $hmacHeader, string $secret): bool
    {
        if ($hmacHeader === '' || $secret === '') {
            return false;
        }

        // Shopify uses base64-encoded HMAC SHA256 (binary)
        $calculated = base64_encode(hash_hmac('sha256', $rawBody, $secret, true));

        return hash_equals($calculated, $hmacHeader);
    }
}