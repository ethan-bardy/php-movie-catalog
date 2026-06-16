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

$movieId = (int) $_GET['id'];

try {
    $movie = Movie::findById($movieId);
} catch (EntityNotFoundException $e) {
    http_response_code(404);
    exit();
}

$webPage = new WebPage('Films - ' . $movie->getTitle());
$webPage->appendCssUrl('css/styleMovie.css');

$title     = $webPage->escapeString($movie->getTitle());
$original  = $webPage->escapeString($movie->getOriginalTitle());
$tagline   = $movie->getTagline() !== null
    ? $webPage->escapeString($movie->getTagline())
    : '';
$overview  = $webPage->escapeString($movie->getOverview());
$date      = $webPage->escapeString($movie->getReleaseDate());
$runtime   = $movie->getRuntime();
$posterUrl = "poster.php?id=" . ($movie->getPosterId() ?? 0) . "&type=movie";


$content  = '<header><h1>Films</h1></header>';
$content .= <<<HTML
                <nav>
                    <a href="index.php">← Tous les films</a>
                    <a href="edit.php?id={$movieId}">Éditer</a>
                    <a href="delete.php?id={$movieId}">Supprimer</a>
                </nav>
                HTML;
$content .= <<<HTML
                <main>
                    <div class="detail-header">
                        <div class="detail-poster">
                            <img src="{$posterUrl}" alt="{$title}">
                        </div>
                        <div class="detail-info">
                            <h2>{$title}</h2>
                            <div class="original-title">{$original}</div>
                            <div class="tagline">{$tagline}</div>
                            <div class="meta">{$date} · {$runtime} min</div>
                            <div class="overview">{$overview}</div>
                        </div>
                    </div>
                    <h3 class="section-title">Acteurs</h3>
                    <div class="cast-list">
                HTML;

$castList = CastCollection::findByMovieId($movieId);

foreach ($castList as $castItem) {
    $peopleId = $castItem->getPeopleId();
    $role     = $webPage->escapeString($castItem->getRole() ?? '');

    try {
        $actor     = People::findById($peopleId);
        $actorName = $webPage->escapeString($actor->getName());
        $avatarUrl = "poster.php?id=" . ($actor->getAvatarId() ?? 0) . "&type=actor";
    } catch (EntityNotFoundException $e) {
        continue;
    }

    $content .= <<<HTML
                    <a class="cast-item" href="actor.php?id={$peopleId}">
                        <img src="{$avatarUrl}" alt="{$actorName}" loading="lazy">
                        <div class="cast-info">
                            <span class="cast-name">{$actorName}</span>
                            <span class="cast-role">{$role}</span>
                        </div>
                    </a>
                    HTML;
}

$content .= '</div></main>';
$content .= '<footer><p>Derniere modification : ' . WebPage::getLastModification() . '</p></footer>';

$webPage->appendContent($content);
echo $webPage->toHTML();
