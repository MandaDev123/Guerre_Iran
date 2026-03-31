<?php

require_once __DIR__ . '/DatabaseConnection.php';

class Publication
{
    private ?int $id;
    private string $titre;
    private string $description;
    private string $datePublication;

    public function __construct(?int $id, string $titre, string $description, string $datePublication)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->datePublication = $datePublication;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDatePublication(): string
    {
        return $this->datePublication;
    }

    public function setDatePublication(string $datePublication): void
    {
        $this->datePublication = $datePublication;
    }

    public static function create(string $titre, string $description, ?string $datePublication = null): int
    {
        $connection = DatabaseConnection::getConnection();
        $date = $datePublication ?? date('Y-m-d H:i:s');

        $sql = 'INSERT INTO publication (titre, description, date_publication) VALUES (:titre, :description, :date_publication)';
        $statement = $connection->prepare($sql);
        $statement->execute([
            'titre' => $titre,
            'description' => $description,
            'date_publication' => $date,
        ]);

        return (int) $connection->lastInsertId();
    }

    public static function getById(int $id): ?Publication
    {
        $connection = DatabaseConnection::getConnection();

        $sql = 'SELECT id, titre, description, date_publication FROM publication WHERE id = :id';
        $statement = $connection->prepare($sql);
        $statement->execute(['id' => $id]);
        $data = $statement->fetch();

        if (!$data) {
            return null;
        }

        return self::fromArray($data);
    }

    public static function getAll(): array
    {
        $connection = DatabaseConnection::getConnection();

        $sql = 'SELECT id, titre, description, date_publication FROM publication ORDER BY date_publication DESC';
        $statement = $connection->query($sql);
        $rows = $statement->fetchAll();

        return array_map(static function (array $row): Publication {
            return self::fromArray($row);
        }, $rows);
    }

    public static function update(int $id, string $titre, string $description, string $datePublication): bool
    {
        $connection = DatabaseConnection::getConnection();

        $sql = 'UPDATE publication
                SET titre = :titre,
                    description = :description,
                    date_publication = :date_publication
                WHERE id = :id';

        $statement = $connection->prepare($sql);

        return $statement->execute([
            'id' => $id,
            'titre' => $titre,
            'description' => $description,
            'date_publication' => $datePublication,
        ]);
    }

    public static function delete(int $id): bool
    {
        $connection = DatabaseConnection::getConnection();

        $sql = 'DELETE FROM publication WHERE id = :id';
        $statement = $connection->prepare($sql);

        return $statement->execute(['id' => $id]);
    }

    private static function fromArray(array $data): Publication
    {
        return new self(
            (int) $data['id'],
            $data['titre'],
            $data['description'],
            $data['date_publication']
        );
    }
}
