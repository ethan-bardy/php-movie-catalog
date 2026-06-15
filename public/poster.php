<?php

declare(strict_types=1);

require '../vendor/autoload.php';

use Entity\Image;
use Entity\Exception\EntityNotFoundException;

putenv('APP_DIR=' . dirname(__DIR__));

// Vérifier le paramètre GET 'id'
if (
    !isset($_GET['id']) ||
    !ctype_digit($_GET['id']) ||
    (int)$_GET['id'] <= 0
) {
    http_response_code(400);  // Bad Request : paramètre invalide
    exit();
}

$id = (int)$_GET['id'];

try {
    $image = Image::findById($id);
} catch (EntityNotFoundException $e) {
    http_response_code(404);  // Not Found : image inexistante
    exit();
}

header('Content-Type: image/jpeg');
echo $image->getJpeg();