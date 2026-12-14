<?php

namespace App\Support;

class ContactInfo
{
    /**
     * Normalize a phone number to international digits for wa.me links:
     * strips "+", spaces and separators, converts a leading "00" or a
     * local leading "0" (Saudi format) into international format.
     */
    public static function normalizeWhatsapp(?string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($value ?? ''));

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '966'.substr($digits, 1);
        }

        return $digits !== '' ? $digits : null;
    }

    public static function whatsappDigits(): string
    {
        $settings = SiteSettings::current();
        $digits = self::normalizeWhatsapp($settings?->whatsapp_number);

        return $digits !== null ? $digits : '966573982778';
    }

    public static function orderWhatsAppDigits(): string
    {
        $settings = SiteSettings::current();
        $digits = self::normalizeWhatsapp($settings?->whatsapp_order_number ?? null);

        return $digits !== null ? $digits : self::whatsappDigits();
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
