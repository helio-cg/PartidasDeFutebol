<?php

namespace App\Support;

use Illuminate\Support\Str;

class PixPayload
{
    /**
     * Build a static PIX "copia e cola" (BR Code) payload.
     */
    public static function build(
        string $key,
        string $merchantName,
        string $merchantCity,
        string|float $amount,
        string $txid,
    ): string {
        $merchantAccount = self::field('00', 'br.gov.bcb.pix')
            .self::field('01', trim($key));

        $payload = self::field('00', '01')
            .self::field('26', $merchantAccount)
            .self::field('52', '0000')
            .self::field('53', '986')
            .self::field('54', number_format((float) $amount, 2, '.', ''))
            .self::field('58', 'BR')
            .self::field('59', self::sanitize($merchantName, 25))
            .self::field('60', self::sanitize($merchantCity, 15));

        $reference = substr(preg_replace('/[^A-Za-z0-9]/', '', $txid) ?: '***', 0, 25);

        $payload .= self::field('62', self::field('05', $reference));
        $payload .= '6304';

        return $payload.self::crc16($payload);
    }

    private static function field(string $id, string $value): string
    {
        return $id.str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT).$value;
    }

    private static function sanitize(string $value, int $limit): string
    {
        $value = strtoupper(Str::ascii($value));
        $value = preg_replace('/[^A-Z0-9 ]/', '', $value) ?? '';

        return substr(trim($value), 0, $limit);
    }

    private static function crc16(string $payload): string
    {
        $crc = 0xFFFF;

        for ($i = 0, $length = strlen($payload); $i < $length; $i++) {
            $crc ^= ord($payload[$i]) << 8;

            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
