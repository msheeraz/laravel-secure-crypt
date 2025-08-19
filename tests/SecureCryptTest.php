<?php

namespace LaravelSecureCrypt\Tests;

use PHPUnit\Framework\TestCase;
use LaravelSecureCrypt\SecureCrypt;

class SecureCryptTest extends TestCase
{
    public function testEncryptDecrypt()
    {
        $passphrase = 'test-passphrase-123';
        $crypt = new SecureCrypt($passphrase);
        $data = 'Sensitive information';

        $encrypted = $crypt->encrypt($data);
        $decrypted = $crypt->decrypt($encrypted);

        $this->assertEquals($data, $decrypted);
    }

    public function testInvalidPassphrase()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('HMAC verification failed');

        $passphrase = 'test-passphrase-123';
        $crypt = new SecureCrypt($passphrase);
        $data = 'Sensitive information';
        $encrypted = $crypt->encrypt($data);

        $wrongCrypt = new SecureCrypt('wrong-passphrase');
        $wrongCrypt->decrypt($encrypted);
    }

    public function testInvalidData()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid base64 encoding');

        $passphrase = 'test-passphrase-123';
        $crypt = new SecureCrypt($passphrase);
        $crypt->decrypt('invalid-base64-data');
    }
}
