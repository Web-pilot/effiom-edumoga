<?php

header('Content-Type: text/plain');

echo "PHP IS WORKING\n";

echo "PHP Version: " . PHP_VERSION . "\n";

echo "Laravel public index exists: ";

echo file_exists(__DIR__ . '/index.php')
    ? 'YES'
    : 'NO';

echo "\nLaravel bootstrap exists: ";

echo file_exists(__DIR__ . '/../bootstrap/app.php')
    ? 'YES'
    : 'NO';

echo "\n";