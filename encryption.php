<?php

declare(strict_types=1);

/** Load one stable key from the environment or a private file outside htdocs. */
function getDiaryEncryptionKey(): string
{
    $environmentKey = getenv('SRO_DIARY_ENCRYPTION_KEY');

    if (is_string($environmentKey) && strlen($environmentKey) >= 32) {
        return $environmentKey;
    }

    $keyFile = __DIR__
        . DIRECTORY_SEPARATOR . 'storage'
        . DIRECTORY_SEPARATOR . 'sro_diary.key';

    if (!is_file($keyFile)) {
        $newKey = bin2hex(random_bytes(32));

        if (file_put_contents($keyFile, $newKey, LOCK_EX) === false) {
            throw new RuntimeException('Unable to create the Diary encryption key.');
        }
    }

    $key = trim((string) file_get_contents($keyFile));

    if (strlen($key) < 32) {
        throw new RuntimeException('The Diary encryption key is invalid.');
    }

    return $key;
}

function encryptData(string $data, string $key): string
{
    $iv = openssl_random_pseudo_bytes(16);
    $ciphertext = openssl_encrypt(
        $data,
        'aes-256-cbc',
        hash('sha256', $key, true),
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($ciphertext === false) {
        throw new RuntimeException('Diary encryption failed.');
    }

    return base64_encode($iv . $ciphertext);
}

function decryptData(string $encryptedData, string $key): string
{
    $decoded = base64_decode($encryptedData, true);

    if ($decoded === false || strlen($decoded) <= 16) {
        throw new RuntimeException('Invalid encrypted diary content.');
    }

    $iv = substr($decoded, 0, 16);
    $ciphertext = substr($decoded, 16);
    $plaintext = openssl_decrypt(
        $ciphertext,
        'aes-256-cbc',
        hash('sha256', $key, true),
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($plaintext === false) {
        throw new RuntimeException('Diary decryption failed.');
    }

    return $plaintext;
}
