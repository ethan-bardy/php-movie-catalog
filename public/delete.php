<?php

declare(strict_types=1);

require '../vendor/autoload.php';

use Entity\Movie;
use Entity\Exception\EntityNotFoundException;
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie->delete();
    header('Location: index.php', true, 302);
    exit();
}

$webPage = new WebPage('Supprimer un film');
$webPage->appendCssUrl('css/styleEdit.css');

$title = $webPage->escapeString($movie->getTitle());

$content  = '<header><h1>Supprimer un film</h1></header>';
$content .= '<nav><a href="index.php">← Retour à l\'accueil</a></nav>';
$content .= <<<HTML
    <main>
        <div class="confirm-box">
            <p>Êtes-vous sûr de vouloir supprimer le film :</p>
            <p class="confirm-title">« {$title} »</p>
            <p class="confirm-warning">Cette action est irréversible.</p>
            <form method="post" action="delete.php?id={$movieId}" class="confirm-form">
                <a href="movie.php?id={$movieId}" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-delete">Supprimer définitivement</button>
            </form>
        </div>
    </main>
    HTML;

$content .= '<footer><p>Dernière modification : ' . WebPage::getLastModification() . '</p></footer>';

$webPage->appendContent($content);
echo $webPage->toHTML();
