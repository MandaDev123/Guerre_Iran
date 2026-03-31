-- Script SQL de creation de la base Journal

CREATE DATABASE IF NOT EXISTS journal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE journal;

CREATE TABLE IF NOT EXISTS publication (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS image (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    url VARCHAR(500) NOT NULL,
    id_publication INT UNSIGNED NOT NULL,
    CONSTRAINT fk_image_publication
        FOREIGN KEY (id_publication)
        REFERENCES publication(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    INDEX idx_image_id_publication (id_publication)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    menu_key VARCHAR(100) NOT NULL,
    menu_label VARCHAR(150) NOT NULL,
    href VARCHAR(255) NOT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_menu_key (menu_key),
    INDEX idx_menu_active_order (is_active, display_order)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

INSERT INTO menu (menu_key, menu_label, href, display_order, is_active)
VALUES
  ('publication_add', 'Ajouter publication', 'admin/publication/create.html', 2, 1),
  ('publication_list', 'Liste publications', 'admin/publications/list.html', 3, 1),
    ('media', 'Mediatheque', '#', 4, 1),
    ('settings', 'Parametres', '#', 5, 1)
ON DUPLICATE KEY UPDATE
    menu_label = VALUES(menu_label),
    href = VALUES(href),
    display_order = VALUES(display_order),
    is_active = VALUES(is_active);
