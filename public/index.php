<?php

declare(strict_types=1);

require '../vendor/autoload.php';

use Entity\Collection\MovieCollection;
use Entity\Collection\GenreCollection;
use Html\WebPage;

putenv('APP_DIR=' . dirname(__DIR__));

$genreId = null;
if (isset($_GET['genreId']) && ctype_digit($_GET['genreId']) && (int) $_GET['genreId'] > 0) {
    $genreId = (int) $_GET['genreId'];
}

$movies = $genreId !== null
    ? MovieCollection::findByGenreId($genreId)
    : MovieCollection::findAll();

$genres = GenreCollection::findAll();

$webPage = new WebPage('Films');
$webPage->appendCssUrl('css/styleInd.css');

$content  = '<header><h1>Films</h1></header>';
$content .= '<div class="actions"><a href="edit.php" class="btn-create">+ Créer un film</a></div>';

$content .= '<nav class="genre-nav">';
$content .= '<a href="index.php">Tous</a>';
foreach ($genres as $genre) {
    $genreName = $webPage->escapeString($genre->getName());
    $gId       = $genre->getId();
    $activeClass = ($genreId === $gId) ? ' class="active"' : '';
    $content .= "<a href=\"index.php?genreId={$gId}\"{$activeClass}>{$genreName}</a>";
}
$content .= '</nav>';

$content .= '<main><div class="movie-grid">';

foreach ($movies as $movie) {
    $title     = $webPage->escapeString($movie->getTitle());
    $id        = $movie->getId();
    $posterUrl = "poster.php?id=" . ($movie->getPosterId() ?? 0) . "&type=movie";

    $content .= <<<HTML
        <a class="movie-card" href="movie.php?id={$id}">
            <img src="{$posterUrl}" alt="{$title}" loading="lazy">
            <div class="card-title">{$title}</div>
        </a>
        HTML;
}

$content .= '</div></main>';
$content .= '<footer><p>Derniere modification : ' . WebPage::getLastModification() . '</p></footer>';

$webPage->appendContent($content);
echo $webPage->toHTML();
