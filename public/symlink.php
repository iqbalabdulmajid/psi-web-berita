<?php
$targetFolder = $_SERVER['DOCUMENT_ROOT'].'/../storage/app/public';
$linkFolder = $_SERVER['DOCUMENT_ROOT'].'/storage';

// If deploying directly to public_html instead of keeping files outside:
if (!file_exists($targetFolder)) {
    $targetFolder = $_SERVER['DOCUMENT_ROOT'].'/storage/app/public';
}

if (!file_exists($targetFolder)) {
    echo "Folder sumber (storage/app/public) tidak ditemukan pada: " . $targetFolder;
    exit;
}

if (file_exists($linkFolder)) {
    echo "Symlink sudah ada atau folder storage di public sudah ada.";
} else {
    try {
        symlink($targetFolder, $linkFolder);
        echo "Symlink berhasil dibuat! Gambar sekarang dapat diakses.";
    } catch (Exception $e) {
        echo "Gagal membuat symlink: " . $e->getMessage();
    }
}
