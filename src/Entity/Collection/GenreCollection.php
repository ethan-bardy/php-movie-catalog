<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Genre;

class GenreCollection
{
    /**
     * Récupère tous les genres triés par nom.
     *
     * @return Genre[]
     */
    public static function findAll(): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
            SELECT id, name
            FROM genre
            ORDER BY name
            SQL
        );
        $stmt->execute();

        return $stmt->fetchAll(MyPdo::getInstance()::FETCH_CLASS, Genre::class);
    }
}
