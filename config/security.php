<?php

/**
 * Escape output for safe HTML rendering.
 */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Get or generate the per-session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden CSRF input field for HTML forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verify a submitted CSRF token against the session token.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Validate and store an uploaded image safely.
 * Returns ['ok' => bool, 'filename' => string, 'error' => string].
 */
function handle_image_upload(array $file, string $dest_dir, string $prefix): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'filename' => '', 'error' => 'File upload failed.'];
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return ['ok' => false, 'filename' => '', 'error' => 'Image exceeds 5MB limit.'];
    }

    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed_exts, true)) {
        return ['ok' => false, 'filename' => '', 'error' => 'Invalid image extension.'];
    }

    $tmp_path = $file['tmp_name'] ?? '';
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $tmp_path) : '';
    if ($finfo) {
        finfo_close($finfo);
    }

    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime, $allowed_mimes, true) || @getimagesize($tmp_path) === false) {
        return ['ok' => false, 'filename' => '', 'error' => 'Uploaded file is not a valid image.'];
    }

    $filename = $prefix . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest_path = rtrim($dest_dir, '/') . '/' . $filename;

    if (!move_uploaded_file($tmp_path, $dest_path)) {
        return ['ok' => false, 'filename' => '', 'error' => 'Failed to save uploaded image.'];
    }

    return ['ok' => true, 'filename' => $filename, 'error' => ''];
}

/**
 * Safely remove an image file within the expected directory without path traversal.
 */
function remove_image_safe(string $dir, string $filename): bool
{
    $base = basename($filename);
    if ($base === '' || $base === '.' || $base === '..') {
        return false;
    }

    $dir_real = realpath($dir);
    $file_path = $dir_real !== false ? $dir_real . DIRECTORY_SEPARATOR . $base : '';
    $file_real = $file_path !== '' ? realpath($file_path) : false;

    if ($dir_real === false || $file_real === false) {
        return false;
    }

    if (strpos($file_real, $dir_real . DIRECTORY_SEPARATOR) !== 0) {
        return false;
    }

    return is_file($file_real) ? unlink($file_real) : false;
}
