<?php

function encryptId($id, $saltKey)
{
    $method = "AES-256-CBC";
    $key = hash('sha256', $saltKey, true);
    $iv = substr(hash('sha256', 'iv_'.$saltKey), 0, 16);
    $encrypted = openssl_encrypt($id, $method, $key, 0, $iv);
    return base64_encode($encrypted);
}

function decryptId($encodedId, $saltKey)
{
    $method = "AES-256-CBC";
    $key = hash('sha256', $saltKey, true);
    $iv = substr(hash('sha256', 'iv_'.$saltKey), 0, 16);
    $decoded = base64_decode($encodedId);
    return openssl_decrypt($decoded, $method, $key, 0, $iv);
}

// Replace with your own secret key
$saltKey = "YOUR_SECRET_SALT_KEY_HERE";
?>
