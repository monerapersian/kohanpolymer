<?php

namespace App\Support;

use Illuminate\Support\Facades\Session;

class Captcha
{
    private const SESSION_PREFIX = 'numeric_captcha.';
    private const EXPIRES_IN = 300;

    public static function generate(string $purpose): string
    {
        $code = (string) random_int(10000, 99999);

        Session::put(self::SESSION_PREFIX . $purpose, [
            'code' => $code,
            'created_at' => time(),
        ]);

        return $code;
    }

    public static function validate(string $purpose, ?string $input): bool
    {
        $key = self::SESSION_PREFIX . $purpose;
        $captcha = Session::get($key);

        if (!is_array($captcha)) {
            return false;
        }

        Session::forget($key);

        if (
            !isset($captcha['code'], $captcha['created_at']) ||
            time() - $captcha['created_at'] > self::EXPIRES_IN
        ) {
            return false;
        }

        if ($input === null) {
            return false;
        }

        $input = self::normalizeDigits(trim($input));

        return hash_equals((string) $captcha['code'], $input);
    }

    public static function forget(string $purpose): void
    {
        Session::forget(self::SESSION_PREFIX . $purpose);
    }

    private static function normalizeDigits(string $value): string
    {
        return strtr($value, [
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);
    }
}