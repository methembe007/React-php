<?php

function base64UrlEncode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode(string $data): string
{
    return base64_decode(strtr($data, '-_', '+/'));
}

function jwtEncode(array $payload): string
{
    $header = ['typ' => 'JWT', 'alg' => JWT_ALGO];

    $payload['exp'] = time() + JWT_EXPIRY;

    $base64Header  = base64UrlEncode(json_encode($header));
    $base64Payload = base64UrlEncode(json_encode($payload));

    $signature = hash_hmac(
        'sha256',
        "$base64Header.$base64Payload",
        JWT_SECRET,
        true
    );

    $base64Signature = base64UrlEncode($signature);

    return "$base64Header.$base64Payload.$base64Signature";
}

function jwtDecode(string $token): array
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        throw new Exception('Invalid token format');
    }

    [$base64Header, $base64Payload, $base64Signature] = $parts;

    $expectedSignature = base64UrlEncode(
        hash_hmac(
            'sha256',
            "$base64Header.$base64Payload",
            JWT_SECRET,
            true
        )
    );

    if (!hash_equals($expectedSignature, $base64Signature)) {
        throw new Exception('Invalid token signature');
    }

    $payload = json_decode(base64UrlDecode($base64Payload), true);

    if (!isset($payload['exp']) || $payload['exp'] < time()) {
        throw new Exception('Token expired');
    }

    return $payload;
}
