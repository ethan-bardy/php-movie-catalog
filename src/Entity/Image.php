<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

class Image
{
    private int $id;
    private string $jpeg;

    public function getId(): int
    {
        return $this->id;
    }

    public function getJpeg(): string
    {
        return $this->jpeg;
    }

    public static function findById(int $id): Image
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
            SELECT id, jpeg
            FROM image  
            WHERE id = :id
            SQL
        );
        $stmt->execute([':id' => $id]);

        $image = $stmt->fetchObject(Image::class);

        if ($image === false) {
            throw new EntityNotFoundException("Image $id not found");
        }

        return $image;
    }
}
