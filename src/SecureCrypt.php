<?php

namespace LaravelSecureCrypt;

use Exception;

class SecureCrypt
{
    private $encryptionKey;
    private $hmacKey;
    private $iterations;
    private $keyLength = 32; // 256 bits for AES-256
    private $hmacLength = 32; // 256 bits for HMAC-SHA256

    public function __construct(string $passphrase, array $config = [])
    {
        if (!extension_loaded('openssl')) {
            throw new Exception('OpenSSL extension is required.');
        }

        $this->iterations = $config['iterations'] ?? 100000;
        $salt = random_bytes(16);
        $this->encryptionKey = $this->deriveKey($passphrase, $salt, $this->keyLength);
        $this->hmacKey = $this->deriveKey($passphrase, $salt, $this->hmacLength, 'hmac');
    }

    private function deriveKey(string $passphrase, string $salt, int $length, string $context = 'encryption'): string
    {
        return hash_pbkdf2(
            'sha256',
            $passphrase,
            $salt . $context,
            $this->iterations,
            $length,
            true
        );
    }

    public function encrypt(string $data): string
    {
        $iv = random_bytes(openssl_cipher_iv_length('AES-256-CBC'));
        $ciphertext = openssl_encrypt(
            $data,
            'AES-256-CBC',
            $this->encryptionKey,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($ciphertext === false) {
            throw new Exception('Encryption failed.');
        }

        $hmac = hash_hmac('sha256', $iv . $ciphertext, $this->hmacKey, true);
        return base64_encode($iv . $ciphertext . $hmac);
    }

    public function decrypt(string $encryptedData): string
    {
        $decoded = base64_decode($encryptedData, true);
        if ($decoded === false) {
            throw new Exception('Invalid base64 encoding.');
        }

        $ivLength = openssl_cipher_iv_length('AES-256-CBC');
        if (strlen($decoded) < $ivLength + $this->hmacLength) {
            throw new Exception('Invalid encrypted data length.');
        }

        $iv = substr($decoded, 0, $ivLength);
        $hmac = substr($decoded, -$this->hmacLength);
        $ciphertext = substr($decoded, $ivLength, -$this->hmacLength);

        $calculatedHmac = hash_hmac('sha256', $iv . $ciphertext, $this->hmacKey, true);
        if (!hash_equals($hmac, $calculatedHmac)) {
            throw new Exception('HMAC verification failed: data tampered or incorrect passphrase.');
        }

        $decrypted = openssl_decrypt(
            $ciphertext,
            'AES-256-CBC',
            $this->encryptionKey,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($decrypted === false) {
            throw new Exception('Decryption failed: incorrect passphrase or corrupted data.');
        }

        return $decrypted;
    }
}
