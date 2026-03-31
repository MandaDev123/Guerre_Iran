<?php

require_once __DIR__ . '/DatabaseConnection.php';

class Menu
{
    public static function getActiveMenus(): array
    {
        $connection = DatabaseConnection::getConnection();

        $columns = self::getMenuColumns($connection);
        if (empty($columns)) {
            return [];
        }

        $keyColumn = in_array('menu_key', $columns, true) ? 'menu_key' : (in_array('menu', $columns, true) ? 'menu' : null);
        $labelColumn = in_array('menu_label', $columns, true) ? 'menu_label' : (in_array('menu', $columns, true) ? 'menu' : null);
        $hrefColumn = in_array('href', $columns, true) ? 'href' : null;

        if ($labelColumn === null || $hrefColumn === null) {
            return [];
        }

        $selectKey = $keyColumn !== null ? "`{$keyColumn}`" : "`{$labelColumn}`";
        $where = in_array('is_active', $columns, true) ? ' WHERE `is_active` = 1' : '';

        $orderParts = [];
        if (in_array('display_order', $columns, true)) {
            $orderParts[] = '`display_order` ASC';
        }
        if (in_array('id', $columns, true)) {
            $orderParts[] = '`id` ASC';
        }
        $orderBy = !empty($orderParts) ? ' ORDER BY ' . implode(', ', $orderParts) : '';

        $sql = "SELECT {$selectKey} AS menu_key, `{$labelColumn}` AS menu_label, `{$hrefColumn}` AS href FROM `menu`{$where}{$orderBy}";

        $statement = $connection->query($sql);
        $rows = $statement->fetchAll();

        return array_map(static function (array $row): array {
            return [
                'key' => $row['menu_key'],
                'label' => $row['menu_label'],
                'href' => $row['href'],
            ];
        }, $rows);
    }

    private static function getMenuColumns(PDO $connection): array
    {
        $statement = $connection->query('SHOW COLUMNS FROM `menu`');
        $rows = $statement->fetchAll();

        if (empty($rows)) {
            return [];
        }

        return array_values(array_filter(array_map(static function (array $row): string {
            return (string) ($row['Field'] ?? '');
        }, $rows)));
    }
}
