<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Cast;
use PDO;

class CastCollection
{
    public static function findByMovieId(int $movieId): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, movieId, peopleId, role, orderIndex
                FROM `cast`
                WHERE movieId = :movieId
                ORDER BY orderIndex
                SQL
        );
        $stmt->execute([':movieId' => $movieId]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Cast::class);
        return $stmt->fetchAll();
    }

    public static function findByPeopleId(int $peopleId): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, movieId, peopleId, role, orderIndex
                FROM `cast`
                WHERE peopleId = :peopleId
                ORDER BY orderIndex
                SQL
        );
        $stmt->execute([':peopleId' => $peopleId]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Cast::class);
        return $stmt->fetchAll();
    }
}
