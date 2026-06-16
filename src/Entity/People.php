<?php

declare(strict_types=1);

namespace Entity;

use Entity\Exception\EntityNotFoundException;
use Database\MyPdo;
use PDO;

class People
{
    private int $id;
    private ?int $avatarId;
    private ?string $birthday;
    private ?string $deathday;
    private string $name;
    private ?string $biography;
    private ?string $placeOfBirth;

    public function getId(): int
    {
        return $this->id;
    }

    public function getAvatarId(): ?int
    {
        return $this->avatarId;
    }

    public function getBirthday(): ?string
    {
        return $this->birthday;
    }

    public function getDeathday(): ?string
    {
        return $this->deathday;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
    }

    public function getPlaceOfBirth(): ?string
    {
        return $this->placeOfBirth;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setAvatarId(?int $avatarId): void
    {
        $this->avatarId = $avatarId;
    }

    public function setBirthday(?string $birthday): void
    {
        $this->birthday = $birthday;
    }

    public function setDeathday(?string $deathday): void
    {
        $this->deathday = $deathday;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setBiography(?string $biography): void
    {
        $this->biography = $biography;
    }

    public function setPlaceOfBirth(?string $placeOfBirth): void
    {
        $this->placeOfBirth = $placeOfBirth;
    }
    public static function findById(int $id): self
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, avatarId, birthday, deathday, name, biography, placeOfBirth
                FROM people
                WHERE id = :id
                SQL
        );
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $people = $stmt->fetch();
        if ($people === false) {
            throw new EntityNotFoundException("People $id not found");
        }
        return $people;
    }
}
