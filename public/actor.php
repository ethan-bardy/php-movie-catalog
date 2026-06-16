<?php

declare(strict_types=1);

require '../vendor/autoload.php';

use Entity\Collection\CastCollection;
use Entity\Exception\EntityNotFoundException;
use Entity\Movie;
use Entity\People;
use Html\WebPage;

putenv('APP_DIR=' . dirname(__DIR__));

if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    exit();
}

$peopleId = (int) $_GET['id'];

try {
    $people = People::findById($peopleId);
} catch (EntityNotFoundException $e) {
    http_response_code(404);
    exit();
}

$webPage = new WebPage('Acteur - ' . $people->getName());
$webPage->appendCssUrl('css/styleActor.css');

$name        = $webPage->escapeString($people->getName());
$birthday    = $people->getBirthday() !== null
    ? $webPage->escapeString($people->getBirthday())
    : '';
$deathday    = $people->getDeathday() !== null
    ? $webPage->escapeString($people->getDeathday())
    : '';
$birthPlace  = $people->getPlaceOfBirth() !== null
    ? $webPage->escapeString($people->getPlaceOfBirth())
    : '';
$biography   = $people->getBiography() !== null
    ? $webPage->escapeString($people->getBiography())
    : '';
$avatarUrl = "poster.php?id=" . ($people->getAvatarId() ?? 0) . "&type=actor";


$dates = $birthday;
if ($deathday !== '') {
    $dates .= ' - ' . $deathday;
}

$content  = '<header><h1>Films</h1></header>';
$content .= '<nav><a href="index.php">← Tous les films</a></nav>';
$content .= <<<HTML
    <main>
        <div class="detail-header">
            <div class="detail-avatar">
                <img src="{$avatarUrl}" alt="{$name}">
            </div>
            <div class="detail-info">
                <h2>{$name}</h2>
                <div class="birth-place">{$birthPlace}</div>
                <div class="dates">{$dates}</div>
                <div class="biography">{$biography}</div>
            </div>
        </div>
        <h3 class="section-title">Films</h3>
        <div class="movie-list">
    HTML;

$castList = CastCollection::findByPeopleId($peopleId);

foreach ($castList as $castItem) {
    $movieId = $castItem->getMovieId();
    $role    = $webPage->escapeString($castItem->getRole() ?? '');

    try {
        $movie     = Movie::findById($movieId);
        $movieTitle = $webPage->escapeString($movie->getTitle());
        $date       = $webPage->escapeString($movie->getReleaseDate());
        $posterUrl = "poster.php?id=" . ($movie->getPosterId() ?? 0) . "&type=movie";
    } catch (EntityNotFoundException $e) {
        continue;
    }

    $content .= <<<HTML
        <a class="movie-item" href="movie.php?id={$movieId}">
            <img src="{$posterUrl}" alt="{$movieTitle}" loading="lazy">
            <div class="movie-item-info">
                <span class="movie-item-title">{$movieTitle}</span>
                <span class="movie-item-date">{$date}</span>
                <span class="movie-item-role">{$role}</span>
            </div>
        </a>
        HTML;
}

$content .= '</div></main>';
$content .= '<footer><p>Dernière modification : ' . WebPage::getLastModification() . '</p></footer>';

$webPage->appendContent($content);
echo $webPage->toHTML();
