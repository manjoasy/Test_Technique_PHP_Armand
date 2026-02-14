# Document de Conception i18n

Ce document détaille la stratégie d'internationalisation pour l'application PHP/JS.

## 1. Gestion des Textes Statiques

### Format des fichiers

Nous utiliserons le format **JSON** pour stocker les traductions des textes statiques.

- **Pourquoi ?** Facilement lisible par PHP (`json_decode`) et utilisable directement en JavaScript. Moins verbeux que le XML et plus flexible que les fichiers `.po` sans dépendance externe compliquée.

### Structure des dossiers

```text
/lang
  /fr.json
  /en.json
  /de.json
```

### Mécanisme de chargement (PHP)

Une classe `I18n` (Singleton) sera responsable de :

1. Détecter la langue (Session -> Cookie -> Header Accept-Language -> Fallback).
2. Charger le fichier JSON correspondant.
3. Fournir une fonction globale `__($key, $placeholders = [])` pour récupérer les textes.

### Mécanisme de chargement (JavaScript)

Pour éviter de charger tous les fichiers, le backend pourra injecter la langue actuelle dans une variable globale ou un attribut `data-lang` sur le `<body>`. jQuery sera utilisé pour charger dynamiquement le fichier JSON si nécessaire, ou plus efficacement, le PHP pourra injecter les traductions nécessaires au front dans un objet JS global.

## 2. Fallback (Langue par défaut)

La langue par défaut sera le **Français (fr)**.
Si une clé est manquante dans `en.json`, le système cherchera dans `fr.json`. Si elle est toujours manquante, la clé elle-même sera affichée pour faciliter le débogage.

## 3. Flux de données

```mermaid
graph TD
    User(Utilisateur) -->|Requête Langue| App(Application PHP)
    App -->|Détéction| Lang{Langue ?}
    Lang -->|FR| FR[Charger fr.json]
    Lang -->|EN| EN[Charger en.json]
    Lang -->|DE| DE[Charger de.json]
    App -->|Injection| HTML[Rendu HTML / JS]
    HTML -->|Traduction| UI(Interface Utilisateur)
```

## 4. Schéma SQL pour les données structurantes

Pour les données en base (ex: statuts, catégories), nous utiliserons une **Table de Traduction Dédiée**.

- **Avantage** : Ne pollue pas la table principale, permet d'ajouter des langues sans modifier le schéma.
- **Exemple** : `status` (id, code) et `status_translations` (id, status_id, locale, label).
