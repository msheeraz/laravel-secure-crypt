<?php

return [
    'passphrase' => env('SECURE_CRYPT_PASSPHRASE', 'default-secure-passphrase'),
    'iterations' => 100000,
];
