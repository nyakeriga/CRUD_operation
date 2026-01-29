<?php
// decrypt_assets.php
require_once __DIR__ . '/Eaod29251.php';

define('ENCRYPTED_DIR', __DIR__ . '/apkstub/apkres/'); // Change if your encrypted assets are elsewhere
define('DECRYPTED_DIR', __DIR__ . '/apkstub/decrypted/'); // Output folder for decrypted assets

// Make sure output directory exists

$defaultFolder = DECRYPTED_DIR;
if (!is_dir($defaultFolder)) {
    mkdir($defaultFolder, 0777, true);
}

// Set your decryption key and IV here (must match what is used in Encrypt/Decrypt)
$sKy = Secrit_Key; // Replace with your actual key if needed
$sIV = SIV;        // Replace with your actual IV if needed

function decrypt_file($src, $dst, $key, $iv) {
    $enc = file_get_contents($src);
    $dec = Decrypt($key, $iv, $enc);
    file_put_contents($dst, $dec);
}

$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ENCRYPTED_DIR));
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $src = $file->getPathname();
    $rel = substr($src, strlen(ENCRYPTED_DIR));
    $dst = DECRYPTED_DIR . $rel;
    $dstDir = dirname($dst);
    if (!is_dir($dstDir)) mkdir($dstDir, 0777, true);
    decrypt_file($src, $dst, $sKy, $sIV);
    echo "Decrypted: $src -> $dst\n";
}
echo "All assets decrypted.\n";
