<?php

declare(strict_types=1);

require '../vendor/autoload.php';

use Html\WebPage;
use Entity\Collection\GenreCollection;

putenv('APP_DIR=' . dirname(__DIR__));

$genres = GenreCollection::findAll();

$html = new WebPage();
$html->setTitle('Liste des genres');

$html->appendContent('<h1>Liste des genres</h1>');
$html->appendContent('<ul>');

foreach ($genres as $genre) {
    $html->appendContent(
        '<li>' . $html->escapeString($genre->getName()) . '</li>'
    );
}

$html->appendContent('</ul>');

echo $html->toHTML();
