<?php

class Ats_Cryptography_Service extends Ats_Base_Singleton
{
    private const ENCRYPTION_SALT = 'ZjZjSSo0$GIY3c7AU#xTuNx&!@MrquTSCaNZzk%$';

    private static function get_encryption_key(): string
    {
        /** @phpstan-ignore-next-line undefined Wordpress constants in wp-config */
        return hash('sha256', AUTH_KEY . SECURE_AUTH_KEY, true);
    }

    /**
     * @param string $plaintext
     * @return string
     */
    public function encrypt_value(string $plaintext): string
    {
        $nonce  = random_bytes(SODIUM_CRYPTO_AEAD_AES256GCM_NPUBBYTES);
        $cipher = sodium_crypto_aead_aes256gcm_encrypt($plaintext, self::ENCRYPTION_SALT, $nonce, self::get_encryption_key());

        return base64_encode($nonce . $cipher);
    }

    function decrypt_value(?string $encryptedText): ?string
    {
        if (empty($encryptedText)) {
            return null;
        }

        $decoded   = base64_decode($encryptedText);
        $nonce     = mb_substr($decoded, 0, SODIUM_CRYPTO_AEAD_AES256GCM_NPUBBYTES, '8bit');
        $cipher    = mb_substr($decoded, SODIUM_CRYPTO_AEAD_AES256GCM_NPUBBYTES, null, '8bit');
        $plaintext = sodium_crypto_aead_aes256gcm_decrypt($cipher, self::ENCRYPTION_SALT, $nonce, self::get_encryption_key());

        if ($plaintext === false) {
            return $encryptedText;
        }

        return $plaintext;
    }
}