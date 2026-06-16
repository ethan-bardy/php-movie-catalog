<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\People;
use PDO;

class PeopleCollection
{
    public static function findAll(): array
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, avatarId, birthday, deathday, name, biography, placeOfBirth
                FROM people
                ORDER BY name
                SQL
        );

        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, People::class);
        return $stmt->fetchAll();
    }
}
