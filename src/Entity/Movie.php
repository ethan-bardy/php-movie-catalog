<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;
use PDO;

class Movie
{
    private int $id;
    private ?int $posterId;
    private string $originalLanguage;
    private string $originalTitle;
    private string $overview;
    private string $releaseDate;
    private int $runtime;
    private ?string $tagline;
    private string $title;

    /**
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return int|null
     */
    public function getPosterId()
    {
        return $this->posterId;
    }

    /**
     * @param int|null $posterId
     */
    public function setPosterId($posterId)
    {
        $this->posterId = $posterId;
    }

    /**
     * @return string
     */
    public function getOriginalLanguage()
    {
        return $this->originalLanguage;
    }

    /**
     * @param string $originalLanguage
     */
    public function setOriginalLanguage($originalLanguage)
    {
        $this->originalLanguage = $originalLanguage;
    }

    /**
     * @return string
     */
    public function getOriginalTitle()
    {
        return $this->originalTitle;
    }

    /**
     * @param string $originalTitle
     */
    public function setOriginalTitle($originalTitle)
    {
        $this->originalTitle = $originalTitle;
    }

    /**
     * @return string
     */
    public function getOverview()
    {
        return $this->overview;
    }

    /**
     * @param string $overview
     */
    public function setOverview($overview)
    {
        $this->overview = $overview;
    }

    /**
     * @return string
     */
    public function getReleaseDate()
    {
        return $this->releaseDate;
    }

    /**
     * @param string $releaseDate
     */
    public function setReleaseDate($releaseDate)
    {
        $this->releaseDate = $releaseDate;
    }

    /**
     * @return int
     */
    public function getRuntime()
    {
        return $this->runtime;
    }

    /**
     * @param int $runtime
     */
    public function setRuntime($runtime)
    {
        $this->runtime = $runtime;
    }

    /**
     * @return string|null
     */
    public function getTagline()
    {
        return $this->tagline;
    }

    /**
     * @param string|null $tagline
     */
    public function setTagline($tagline)
    {
        $this->tagline = $tagline;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param string $title
     */
    public function setTitle($title)
    {
        $this->title = $title;
    }
    public static function findById(int $id): Movie
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, posterId, originalLanguage, originalTitle,
                       overview, releaseDate, runtime, tagline, title
                FROM movie
                WHERE id = :id
                SQL
        );
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Movie::class);
        $movie = $stmt->fetch();
        if ($movie === false) {
            throw new EntityNotFoundException("Movie $id not found");
        }
        return $movie;
    }

    public static function create(
        string $title,
        string $originalTitle,
        string $originalLanguage,
        string $overview,
        string $releaseDate,
        int $runtime,
        ?string $tagline
    ): Movie {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
            INSERT INTO movie
                (posterId, originalLanguage, originalTitle, overview,
                 releaseDate, runtime, tagline, title)
            VALUES
                (NULL, :originalLanguage, :originalTitle, :overview,
                 :releaseDate, :runtime, :tagline, :title)
            SQL
        );
        $stmt->execute([
            ':originalLanguage' => $originalLanguage,
            ':originalTitle' => $originalTitle,
            ':overview' => $overview,
            ':releaseDate' => $releaseDate,
            ':runtime' => $runtime,
            ':tagline' => $tagline,
            ':title' => $title,
        ]);

        return self::findById((int) MyPdo::getInstance()->lastInsertId());
    }

    public function update(): void
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
            UPDATE movie
            SET originalLanguage = :originalLanguage,
                originalTitle = :originalTitle,
                overview = :overview,
                releaseDate = :releaseDate,
                runtime = :runtime,
                tagline = :tagline,
                title = :title
            WHERE id = :id
            SQL
        );
        $stmt->execute([
            ':originalLanguage' => $this->originalLanguage,
            ':originalTitle' => $this->originalTitle,
            ':overview' => $this->overview,
            ':releaseDate' => $this->releaseDate,
            ':runtime' => $this->runtime,
            ':tagline' => $this->tagline,
            ':title' => $this->title,
            ':id' => $this->id,
        ]);
    }

    public function delete(): void
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
            DELETE FROM movie
            WHERE id = :id
            SQL
        );
        $stmt->execute([':id' => $this->id]);
    }
}
