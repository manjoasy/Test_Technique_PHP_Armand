# Structure SQL i18n

Ce document présente la structure MariaDB recommandée pour gérer les données structurantes traduites (statuts, types, catégories).

## 1. Structure des tables

Nous adoptons une approche par **Table de Traduction**. Chaque entité nécessitant une traduction possède sa table principale et sa table de traduction associée.

```sql
-- Table principale des statuts (données techniques)
CREATE TABLE `status` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE, -- ex: 'PENDING', 'VALIDATED'
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des traductions des statuts
CREATE TABLE `status_translations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `status_id` INT NOT NULL,
  `locale` CHAR(2) NOT NULL, -- 'fr', 'en', 'de'
  `label` VARCHAR(255) NOT NULL,
  UNIQUE KEY `unique_translation` (`status_id`, `locale`),
  FOREIGN KEY (`status_id`) REFERENCES `status`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## 2. Exemple de données

```sql
-- Insertion des statuts
INSERT INTO `status` (`id`, `code`) VALUES (1, 'PENDING'), (2, 'ACTIVE');

-- Insertion des traductions
INSERT INTO `status_translations` (`status_id`, `locale`, `label`) VALUES
(1, 'fr', 'En attente'),
(1, 'en', 'Pending'),
(1, 'de', 'Ausstehend'),
(2, 'fr', 'Actif'),
(2, 'en', 'Active'),
(2, 'de', 'Aktiv');
```

## 3. Exemple de requête SQL

Pour récupérer les statuts dans la langue de l'utilisateur (avec fallback sur le français si la langue n'est pas disponible) :

```sql
SELECT
    s.code,
    COALESCE(t_target.label, t_fr.label, s.code) as translated_label
FROM `status` s
-- Traduction dans la langue cible (ex: 'de')
LEFT JOIN `status_translations` t_target
    ON s.id = t_target.status_id AND t_target.locale = 'de'
-- Traduction de secours (fr)
LEFT JOIN `status_translations` t_fr
    ON s.id = t_fr.status_id AND t_fr.locale = 'fr'
WHERE s.code = 'PENDING';
```

**Note :** Le `COALESCE` permet de garantir l'affichage d'un label même en cas d'absence totale de traduction dans la table dédiée.
