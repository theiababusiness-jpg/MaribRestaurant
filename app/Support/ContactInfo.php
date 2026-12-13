<?php

namespace App\Support;

class ContactInfo
{
    public static function whatsappDigits(): string
    {
        $settings = SiteSettings::current();
        $digits = preg_replace('/\D+/', '', (string) ($settings?->whatsapp_number ?? ''));

        return $digits !== '' ? $digits : '966573982778';
    }

    public static function telHref(?string $value = null): string
    {
        $raw = trim((string) ($value ?: (SiteSettings::current()?->support_phone ?? '')));

        if ($raw === '') {
            $raw = '0138092388';
        }

        if (str_starts_with($raw, '+')) {
            return preg_replace('/\s+/', '', $raw);
        }

        $digits = preg_replace('/\D+/', '', $raw);

        if (str_starts_with($digits, '0')) {
            return '+966'.substr($digits, 1);
        }

        if (str_starts_with($digits, '966')) {
            return '+'.$digits;
        }

        return $raw;
    }

    public static function supportPhone(): string
    {
        $value = trim((string) (SiteSettings::current()?->support_phone ?? ''));

        return $value !== '' ? $value : '0138092388';
    }
}
