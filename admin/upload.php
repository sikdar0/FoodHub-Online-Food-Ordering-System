<?php

function uploadFoodImage($file) {

    if (!$file ||
        $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Image upload failed.");
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException("Maximum image size is 2 MB.");
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException("Invalid uploaded file.");
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime]) ||
        @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException(
            "Only JPG, PNG and WEBP images are allowed."
        );
    }

    $extension = $allowed[$mime];

    $filename = bin2hex(random_bytes(16))
                . "." . $extension;

    $folder = __DIR__ . '/../images/';

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0755, true)) {
            throw new RuntimeException(
                "Cannot create image folder."
            );
        }
    }

    $destination = $folder . $filename;

    if (!move_uploaded_file(
        $file['tmp_name'],
        $destination
    )) {
        throw new RuntimeException("Cannot save image.");
    }

    return '/foodhub/images/' . $filename;
}