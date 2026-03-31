<?php

require_once __DIR__ . '/../../BackOffice/model/DatabaseConnection.php';

class FrontPublicationModel
{
    public static function countAll(): int
    {
        $connection = DatabaseConnection::getConnection();
        $statement = $connection->query('SELECT COUNT(*) AS total FROM publication');
        $row = $statement->fetch();

        return (int) ($row['total'] ?? 0);
    }

    public static function getPaginated(int $limit, int $offset): array
    {
        $connection = DatabaseConnection::getConnection();

        $sql = 'SELECT id, titre, description, date_publication
                FROM publication
                ORDER BY date_publication DESC, id DESC
                LIMIT :limit OFFSET :offset';

        $statement = $connection->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public static function getById(int $id): ?array
    {
        $connection = DatabaseConnection::getConnection();

        $sql = 'SELECT id, titre, description, date_publication
                FROM publication
                WHERE id = :id
                LIMIT 1';

        $statement = $connection->prepare($sql);
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row ?: null;
    }

    public static function buildExcerpt(string $html, int $maxLength = 140): string
    {
        $text = trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($text === '') {
            return 'Aucun extrait disponible.';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($text) <= $maxLength) {
                return $text;
            }

            return rtrim(mb_substr($text, 0, $maxLength)) . '...';
        }

        if (strlen($text) <= $maxLength) {
            return $text;
        }

        return rtrim(substr($text, 0, $maxLength)) . '...';
    }

    public static function extractFirstImage(string $html): ?string
    {
        if (trim($html) === '') {
            return null;
        }

        $doc = new DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();

        $images = $doc->getElementsByTagName('img');
        if ($images->length === 0) {
            return null;
        }

        $src = (string) $images->item(0)->getAttribute('src');

        return $src !== '' ? $src : null;
    }
}
