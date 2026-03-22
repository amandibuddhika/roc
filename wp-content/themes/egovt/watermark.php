<?php
// Sanitize input
$image = isset($_GET['img']) ? esc_url_raw($_GET['img']) : '';
if (!$image) exit;

// Only allow HTTP/HTTPS images (basic safety)
if (!preg_match('#^https?://#', $image)) exit;

// Create image from URL
$src = imagecreatefromjpeg($image);
if (!$src) exit;

// Set watermark text
$black = imagecolorallocate($src, 0, 0, 0);
imagestring($src, 5, 10, imagesy($src)-20, 'Dept. of Registrar of Companies', $black);

// Output image
header('Content-Type: image/jpeg');
imagejpeg($src);
imagedestroy($src);
