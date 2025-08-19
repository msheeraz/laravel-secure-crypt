<?php

require __DIR__ . '/../src/SecureCrypt.php';

use LaravelSecureCrypt\SecureCrypt;

$passphrase = 'your-secure-passphrase-here';
$crypt = new SecureCrypt($passphrase);

try {
    $data = 'Sensitive information';
    $encrypted = $crypt->encrypt($data);
    echo "Encrypted: $encrypted\n";

    $decrypted = $crypt->decrypt($encrypted);
    echo "Decrypted: $decrypted\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
