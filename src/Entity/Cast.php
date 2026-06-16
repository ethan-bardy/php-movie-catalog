<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;
use PDO;

class Cast
{
    private int $id;
    private int $movieId;
    private int $peopleId;
    private ?string $role;
    private int $orderIndex;

    public function getId(): int
    {
        return $this->id;
    }

    public function getMovieId(): int
    {
        return $this->movieId;
    }

    public function getPeopleId(): int
    {
        return $this->peopleId;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function getOrderIndex(): int
    {
        return $this->orderIndex;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setMovieId(int $movieId): void
    {
        $this->movieId = $movieId;
    }

    public function setPeopleId(int $peopleId): void
    {
        $this->peopleId = $peopleId;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }

    public function setOrderIndex(int $orderIndex): void
    {
        $this->orderIndex = $orderIndex;
    }
    public static function findById(int $id): self
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, movieId, peopleId, role, orderIndex
                FROM `cast`
                WHERE id = :id
                SQL
        );
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $cast = $stmt->fetch();
        if ($cast === false) {
            throw new EntityNotFoundException("Cast $id not found");
        }
        return $cast;
    }
}
