<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/encryption.php';

$plainText = 'Private diary content with symbols: !@# and 中文';
$encrypted = encryptData($plainText, getDiaryEncryptionKey());
$decrypted = decryptData($encrypted, getDiaryEncryptionKey());

assert($encrypted !== $plainText);
assert($decrypted === $plainText);

echo "Diary encryption test passed.\n";
