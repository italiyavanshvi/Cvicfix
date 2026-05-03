<?php
require 'c:\xampp\htdocs\CivicFix - Copy\php\config.php';

$queries = [
    "UPDATE complaints SET ward='Ward - Varachha' WHERE ward LIKE '%Varachha%'",
    "UPDATE users SET ward='Ward - Varachha' WHERE ward LIKE '%Varachha%'",
    "UPDATE complaints SET ward='Ward - Yogi Chowk' WHERE ward LIKE '%Yogi Chowk%'",
    "UPDATE users SET ward='Ward - Yogi Chowk' WHERE ward LIKE '%Yogi Chowk%'",
    "UPDATE complaints SET ward='Ward - Vesu' WHERE ward LIKE '%Vesu%'",
    "UPDATE users SET ward='Ward - Vesu' WHERE ward LIKE '%Vesu%'",
    "UPDATE complaints SET ward='Ward - Katargam' WHERE ward LIKE '%Katargam%'",
    "UPDATE users SET ward='Ward - Katargam' WHERE ward LIKE '%Katargam%'",
    "UPDATE complaints SET ward='Ward - Adajan' WHERE ward LIKE '%Adajan%'",
    "UPDATE users SET ward='Ward - Adajan' WHERE ward LIKE '%Adajan%'"
];

foreach ($queries as $q) {
    db()->query($q);
}
echo "Wards updated successfully.";
