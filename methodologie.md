# Méthodologie et Bonnes Pratiques

Ce document décrit l'organisation du travail et les points de vigilance pour le déploiement de l'i18n.

## 1. Organisation du travail

L'approche sera modulaire pour éviter de paralyser le développement :

1. **Core i18n** : Mise en place de la classe PHP et des utilitaires JS.
2. **Migration par module** : Prioriser les modules les plus critiques (ex: Tunnel d'achat, Profil).
3. **Extraction des chaînes** : Utilisation d'expressions régulières pour identifier les textes en dur et les remplacer par `__('key')`.

## 2. Stratégie de Commits Git

- **Feature branch** : `feature/i18n-foundation` pour le moteur.
- **Atomic Commits** :
  - `i18n: add translation engine (PHP singleton + helper)`
  - `i18n: add base JSON translation files (FR/EN/DE)`
  - `i18n: migrate login module to i18n`
  - `i18n: update user status to use DB translations`

## 3. Points de vigilance

- **Performance** :
  - Mettre en cache les fichiers JSON après chargement.
  - Utiliser des index sur les colonnes `locale` et `entity_id` en base.
- **Maintenance** :
  - Documenter les clés de traduction pour éviter les doublons (ex: `login.button.submit` vs `auth.submit`).
  - Utiliser des clés hiérarchiques.
- **Dette technique** :
  - Éviter la concaténation de chaînes traduites (`'Hello ' . $name`). Utiliser des placeholders (`'Hello :name'`).

## 4. Évolutivité (Ajout d'une nouvelle langue)

L'architecture permet d'ajouter une langue (ex: Espagnol) sans toucher au code :

1. Créer `lang/es.json`.
2. Insérer les lignes correspondantes dans les tables `*_translations` en base.
3. Le système détectera automatiquement la nouvelle locale via la configuration.
