<?php

declare(strict_types=1);

require '../vendor/autoload.php';


use Entity\Exception\EntityNotFoundException;
use Entity\Image;

putenv('APP_DIR=' . dirname(__DIR__));

$type = ($_GET['type'] ?? 'movie') === 'actor' ? 'actor' : 'movie';
$defaultImage = $type === 'actor' ? 'img/actor.svg' : 'img/movie.svg';

if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
    header('Location: ' . $defaultImage, true, 302);
    exit();
}

$id = (int) $_GET['id'];

try {
    $image = Image::findById($id);
} catch (EntityNotFoundException $e) {
    header('Location: ' . $defaultImage, true, 302);
    exit();
}

header('Content-Type: image/jpeg');
echo $image->getJpeg();