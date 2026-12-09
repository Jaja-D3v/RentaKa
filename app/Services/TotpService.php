<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;

class TotpService
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generateSecret(): string
    {
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= self::ALPHABET[random_int(0, 31)];
        }
        return $secret;
    }

    public function verify(string $secret, string $code, int $window = 1): bool
    {
        if (!preg_match('/^\d{6}$/', $code)) return false;
        $slice = intdiv(time(), 30);
        for ($offset = -$window; $offset <= $window; $offset++) if (hash_equals($this->code($secret, $slice + $offset), $code)) return true;
        return false;
    }
    public function matchingStep(string $secret, string $code, int $window = 1): ?int
    {
        if (!preg_match('/^\d{6}$/', $code)) return null;
        $slice = intdiv(time(), 30);
        for ($offset = -$window; $offset <= $window; $offset++) if (hash_equals($this->code($secret, $slice + $offset), $code)) return $slice + $offset;
        return null;
    }

    public function provisioningUri(string $email, string $secret): string
    {
        return 'otpauth://totp/' . rawurlencode('RentSpace:' . $email) . '?secret=' . $secret . '&issuer=RentSpace&period=30&digits=6';
    }

    public function recoveryCodes(): array
    {
        return collect(range(1, 8))->map(fn() => strtoupper(bin2hex(random_bytes(4))))->all();
    }

    public function hashRecoveryCodes(array $codes): array
    {
        return array_map(fn($code) => Hash::make($code), $codes);
    }

    private function code(string $secret, int $slice): string
    {
        $binary = $this->decode($secret);
        $hash = hash_hmac('sha1', pack('N*', 0, $slice), $binary, true);
        $offset = ord($hash[19]) & 0x0f;
        $number = ((ord($hash[$offset]) & 0x7f) << 24) | (ord($hash[$offset + 1]) << 16) | (ord($hash[$offset + 2]) << 8) | ord($hash[$offset + 3]);
        return str_pad((string) ($number % 1000000), 6, '0', STR_PAD_LEFT);
    }

    private function decode(string $secret): string
    {
        $bits = '';
        foreach (str_split(strtoupper($secret)) as $character) {
            $position = strpos(self::ALPHABET, $character);
            if ($position === false) throw new \InvalidArgumentException('Invalid TOTP secret.');
            $bits .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
        }
        $result = '';
        foreach (str_split(substr($bits, 0, intdiv(strlen($bits), 8) * 8), 8) as $byte) $result .= chr(bindec($byte));
        return $result;
    }
}
