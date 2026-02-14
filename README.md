# Test Technique - Conception i18n

Ce projet présente une stratégie complète d'internationalisation pour une application PHP/JS (jQuery) avec base de données MariaDB.

## Logique Globale

L'approche repose sur deux piliers :

1. **Textes statiques (Code)** : Gérés via des fichiers JSON (`lang/*.json`) pour la simplicité et la performance (compatibilité JSON native en PHP et JS).
2. **Données structurantes (DB)** : Gérées via des tables de traduction dédiées (`*_translations`) pour permettre une extensibilité infinie sans modifier le schéma des tables principales.

## Structure du Projet

- `conception_i18n.md` : Document d'architecture détaillé.
- `sql_structure.md` : Schéma MariaDB et exemples de requêtes avec fallback.
- `methodologie.md` : Guide sur l'organisation du travail et l'ajout de langues.
- `i18n_php_example.php` : Moteur de traduction PHP (Singleton + Helper).
- `i18n_js_example.js` : Utilitaire de traduction Frontend (jQuery).
- `lang/` : Répertoire contenant les fichiers de traduction (FR, EN, DE).

## Utilisation Rapide

### PHP

```php
require_once 'i18n_php_example.php';
echo __('welcome_message', ['name' => 'Jean']);
// Affiche : Bienvenue, Jean ! (en FR)
```

### JavaScript

```javascript
// Les éléments avec [data-i18n] sont traduits automatiquement
// <span data-i18n="login_button"></span>
I18n.translatePage();
```

### SQL

Le système utilise un `LEFT JOIN` avec `COALESCE` pour assurer que le texte français est affiché si la langue cible (ex: Allemand) n'a pas encore de traduction pour un enregistrement spécifique.

## Points Clés

- **Scalabilité** : L'ajout d'une 4ème langue se fait en créant un JSON et en insérant des lignes en base, sans changer le code.
- **Robustesse** : Système de fallback intégré (FR par défaut).
- **Performance** : Chargement unique des traductions par requête côté backend.
