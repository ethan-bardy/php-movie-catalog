<?php

declare(strict_types=1);

require '../vendor/autoload.php';

use Entity\Movie;
use Entity\Exception\EntityNotFoundException;
use Html\WebPage;

putenv('APP_DIR=' . dirname(__DIR__));

$movie = null;
if (isset($_GET['id'])) {
    if (!ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
        http_response_code(400);
        exit();
    }
    try {
        $movie = Movie::findById((int) $_GET['id']);
    } catch (EntityNotFoundException $e) {
        http_response_code(404);
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title            = trim($_POST['title'] ?? '');
    $originalTitle    = trim($_POST['originalTitle'] ?? '');
    $originalLanguage = trim($_POST['originalLanguage'] ?? '');
    $overview         = trim($_POST['overview'] ?? '');
    $releaseDate      = trim($_POST['releaseDate'] ?? '');
    $runtime          = (int) ($_POST['runtime'] ?? 0);
    $tagline          = trim($_POST['tagline'] ?? '');

    if ($title === '') {
        http_response_code(400);
        exit('Le titre est obligatoire');
    }

    if ($movie !== null) {
        $movie->setTitle($title);
        $movie->setOriginalTitle($originalTitle);
        $movie->setOriginalLanguage($originalLanguage);
        $movie->setOverview($overview);
        $movie->setReleaseDate($releaseDate);
        $movie->setRuntime($runtime);
        $movie->setTagline($tagline !== '' ? $tagline : null);
        $movie->update();
        $newId = $movie->getId();
    } else {
        $newMovie = Movie::create(
            $title,
            $originalTitle,
            $originalLanguage,
            $overview,
            $releaseDate,
            $runtime,
            $tagline !== '' ? $tagline : null
        );
        $newId = $newMovie->getId();
    }

    header('Location: movie.php?id=' . $newId, true, 302);
    exit();
}

$webPage = new WebPage($movie !== null ? 'Éditer un film' : 'Créer un film');
$webPage->appendCssUrl('css/styleEdit.css');

$title            = $movie !== null ? $webPage->escapeString($movie->getTitle()) : '';
$originalTitle    = $movie !== null ? $webPage->escapeString($movie->getOriginalTitle()) : '';
$originalLanguage = $movie !== null ? $webPage->escapeString($movie->getOriginalLanguage()) : '';
$overview         = $movie !== null ? $webPage->escapeString($movie->getOverview()) : '';
$releaseDate      = $movie !== null ? $webPage->escapeString($movie->getReleaseDate()) : '';
$runtime          = $movie !== null ? $movie->getRuntime() : '';
$tagline          = $movie !== null && $movie->getTagline() !== null
    ? $webPage->escapeString($movie->getTagline())
    : '';

$formAction = $movie !== null ? 'edit.php?id=' . $movie->getId() : 'edit.php';
$pageTitle  = $movie !== null ? 'Éditer un film' : 'Créer un film';

$content  = '<header><h1>' . $pageTitle . '</h1></header>';
$content .= '<nav><a href="index.php">← Retour à l\'accueil</a></nav>';
$content .= <<<HTML
    <main>
        <form method="post" action="{$formAction}" class="movie-form">
            <label>
                Titre *
                <input type="text" name="title" value="{$title}" required>
            </label>
            <label>
                Titre original
                <input type="text" name="originalTitle" value="{$originalTitle}">
            </label>
            <label>
                Langue originale
                <input type="text" name="originalLanguage" value="{$originalLanguage}" maxlength="10">
            </label>
            <label>
                Date de sortie
                <input type="date" name="releaseDate" value="{$releaseDate}">
            </label>
            <label>
                Durée (minutes)
                <input type="number" name="runtime" value="{$runtime}" min="0">
            </label>
            <label>
                Slogan (tagline)
                <input type="text" name="tagline" value="{$tagline}">
            </label>
            <label>
                Résumé
                <textarea name="overview" rows="5">{$overview}</textarea>
            </label>
            <button type="submit">Enregistrer</button>
        </form>
    </main>
    HTML;

$content .= '<footer><p>Dernière modification : ' . WebPage::getLastModification() . '</p></footer>';

$webPage->appendContent($content);
echo $webPage->toHTML();
