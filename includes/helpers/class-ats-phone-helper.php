<?php

/**
 * Normalizes phone numbers from the application form to the international format the ATS API expects.
 *
 * The API (EF2GO, App\Rules\MobilePhoneNumber) only accepts numbers with a country code (+31..., 0031...).
 * Candidates type national numbers (0612345678) and pick a country in the form, so the plugin composes
 * the international number here. Whether the number is a real mobile number stays the API's call.
 *
 * @since      1.0.29
 * @package    Ats
 * @subpackage Ats/includes
 */

class Ats_Phone_Helper
{
    /**
     * Country calling code used when the form does not send one (or sends an unusable one).
     */
    public const DEFAULT_COUNTRY_CODE = '+31';

    /**
     * Compose an international number ("+31612345678") from the typed number and the selected country code.
     *
     * - Spaces, hyphens, dots, parentheses and slashes are removed.
     * - A number that already carries a country code (+48..., 0048...) is respected; the selected country is ignored.
     * - Otherwise one leading trunk zero is dropped and the country code is prepended.
     * - An empty input results in null so the API treats the field as absent.
     *
     * The result is not guaranteed to be valid; use is_valid_shape() for a cheap check before calling the API.
     *
     * @param string|null $number      The number as typed by the candidate.
     * @param string|null $countryCode The selected country calling code, e.g. "+31" or "31".
     *
     * @return string|null
     */
    public static function normalize(?string $number, ?string $countryCode = null): ?string
    {
        $number = preg_replace('/[\s\-.()\/]+/', '', trim((string) $number));

        if ($number === null || $number === '') {
            return null;
        }

        if (str_starts_with($number, '00')) {
            $number = '+' . substr($number, 2);
        }

        if (str_starts_with($number, '+')) {
            return $number;
        }

        $number = preg_replace('/^0/', '', $number);

        return self::sanitize_country_code($countryCode) . $number;
    }

    /**
     * Turn whatever the form sent as country code into "+<digits>", falling back to the default.
     *
     * @param string|null $countryCode
     *
     * @return string
     */
    public static function sanitize_country_code(?string $countryCode): string
    {
        $digits = preg_replace('/\D/', '', (string) $countryCode);

        if ($digits === null || $digits === '' || strlen($digits) > 4 || $digits[0] === '0') {
            return self::DEFAULT_COUNTRY_CODE;
        }

        return '+' . $digits;
    }

    /**
     * Whether a normalized number looks like an E.164 number: "+" followed by 7 to 15 digits, not starting with 0.
     *
     * Null (no number given) is considered valid; presence is checked elsewhere.
     *
     * @param string|null $number
     *
     * @return bool
     */
    public static function is_valid_shape(?string $number): bool
    {
        return $number === null || preg_match('/^\+[1-9]\d{6,14}$/', $number) === 1;
    }
}
