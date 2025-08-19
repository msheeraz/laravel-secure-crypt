# Laravel Secure Crypt

`laravel-secure-crypt` is a robust encryption/decryption library for Laravel and standalone PHP applications. It uses **AES-256-CBC** for encryption, **PBKDF2** for secure key derivation, and **HMAC-SHA256** for integrity verification, ensuring confidentiality, integrity, and resistance to common cryptographic attacks. The library is designed for seamless integration with Laravel via a service provider and configuration, while also supporting standalone PHP projects with minimal dependencies.

## Table of Contents
- [Features](#features)
- [Requirements](#requirements)
- [Project Structure](#project-structure)
- [Installation](#installation)
  - [Laravel Installation](#laravel-installation)
  - [Standalone PHP Installation](#standalone-php-installation)
- [Usage](#usage)
  - [Laravel Usage](#laravel-usage)
  - [Standalone PHP Usage](#standalone-php-usage)
- [Configuration](#configuration)
  - [Laravel Configuration](#laravel-configuration)
  - [Standalone PHP Configuration](#standalone-php-configuration)
- [Testing](#testing)
  - [Running Tests](#running-tests)
  - [Continuous Integration](#continuous-integration)
- [Security Considerations](#security-considerations)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [FAQ](#faq)
- [License](#license)
- [Acknowledgments](#acknowledgments)
- [Badges](#badges)

---

## Features
- **Strong Encryption**: Utilizes AES-256-CBC, a widely trusted symmetric encryption algorithm.
- **Secure Key Derivation**: Employs PBKDF2 with a high iteration count to resist brute-force attacks.
- **Integrity Verification**: Uses HMAC-SHA256 to ensure data integrity and prevent tampering.
- **Laravel Integration**: Service provider + configuration for seamless Laravel use.
- **Standalone PHP Support**: Fully compatible with non-Laravel PHP projects.
- **Secure Defaults**: Random IVs, constant-time HMAC comparison, robust error handling.
- **Comprehensive Testing**: Unit tests cover encryption, decryption, and error scenarios.

---

## Requirements
- **PHP**: 7.4 or higher
- **OpenSSL Extension**: Required for encryption operations
- **Composer**: For dependency management
- **Laravel**: 8 or higher (optional, for Laravel integration)
- **OS**: Linux, macOS, Windows, or any OS supporting PHP

---

## Project Structure

```
laravel-secure-crypt/
├── src/
│   ├── SecureCrypt.php
│   └── Providers/
│       └── SecureCryptServiceProvider.php
├── tests/
│   └── SecureCryptTest.php
├── config/
│   └── secure-crypt.php
├── examples/
│   └── example.php
├── .gitignore
├── composer.json
├── LICENSE
├── README.md
└── phpunit.xml
```

---

## Installation

### Laravel Installation

#### 1. Install Laravel (if needed)
```bash
composer create-project laravel/laravel my-laravel-app
cd my-laravel-app
```
Or navigate to an existing project:
```bash
cd path/to/your/laravel-project
```

#### 2. Require the package
```bash
composer require xai/laravel-secure-crypt
```

#### 3. Verify environment
```bash
php -v          # PHP >= 7.4
php -m | grep openssl
```
Enable OpenSSL if missing and restart PHP-FPM/Apache.

#### 4. Register the Service Provider  
Laravel auto-discovers. If disabled, add manually in `config/app.php`:
```php
'providers' => [
    LaravelSecureCrypt\Providers\SecureCryptServiceProvider::class,
],
```

#### 5. Publish the config
```bash
php artisan vendor:publish --tag=config
```
Creates `config/secure-crypt.php`.

#### 6. Configure passphrase
In `.env`:
```env
SECURE_CRYPT_PASSPHRASE=your-secure-passphrase-here
```

#### 7. Verify integration  
Clear cached config:
```bash
php artisan config:clear
```

---

### Standalone PHP Installation

#### 1. Init project
```bash
mkdir my-php-project && cd my-php-project
composer init --require=php:^7.4
```

#### 2. Require package
```bash
composer require xai/laravel-secure-crypt
```

#### 3. Verify environment
```bash
php -v
php -m | grep openssl
```

#### 4. Configure passphrase
```php
$passphrase = 'your-secure-passphrase-here';
```

Or use `.env` with `vlucas/phpdotenv`:
```bash
composer require vlucas/phpdotenv
```

---

## Usage

### Laravel Usage
```php
use LaravelSecureCrypt\SecureCrypt;

$crypt = app(SecureCrypt::class);
$data = "Sensitive information";

$encrypted = $crypt->encrypt($data);
$decrypted = $crypt->decrypt($encrypted);

echo "Encrypted: $encrypted\n";
echo "Decrypted: $decrypted\n";
```

### Standalone PHP Usage
```php
require 'vendor/autoload.php';

use LaravelSecureCrypt\SecureCrypt;

$passphrase = 'your-secure-passphrase-here';
$crypt = new SecureCrypt($passphrase);

$data = "Sensitive information";

$encrypted = $crypt->encrypt($data);
$decrypted = $crypt->decrypt($encrypted);

echo "Encrypted: $encrypted\n";
echo "Decrypted: $decrypted\n";
```

---

## Configuration

### Laravel
`config/secure-crypt.php`
```php
return [
    'passphrase' => env('SECURE_CRYPT_PASSPHRASE', 'default-secure-passphrase'),
    'iterations' => 100000,
];
```

### Standalone
```php
$crypt = new SecureCrypt('your-secure-passphrase-here', [
    'iterations' => 100000,
]);
```

---

## Testing

Run:
```bash
composer install
vendor/bin/phpunit
```

---

## Security Considerations
- Use a random 16+ character passphrase.
- Store in `.env` or a key management service.
- Never commit secrets to Git.

---

## Contributing
1. Fork the repo  
2. Create a branch  
3. Add feature + tests  
4. Submit PR

---

## License
MIT License

---

## Badges
![Build Status](https://github.com/msheeraz/laravel-secure-crypt/actions/workflows/phpunit.yml/badge.svg)  
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)
