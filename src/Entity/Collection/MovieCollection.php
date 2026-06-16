<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Movie;
use Entity\Exception\EntityNotFoundException;
use PDO;

class MovieCollection
{
    public static function findAll(): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, posterId, originalLanguage, originalTitle,
                       overview, releaseDate, runtime, tagline, title
                FROM movie
                ORDER BY title
                SQL
        );
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, Movie::class);
        return $stmt->fetchAll();
    }

    public static function findByGenreId(int $genreId): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT m.id, m.posterId, m.originalLanguage, m.originalTitle,
                       m.overview, m.releaseDate, m.runtime, m.tagline, m.title
                FROM movie m
                JOIN movie_genre mg ON m.id = mg.movieId
                WHERE mg.genreId = :genreId
                ORDER BY m.title
                SQL
        );
        $stmt->execute([':genreId' => $genreId]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Movie::class);
        return $stmt->fetchAll();
    }
}
