<?php

/**
 * Classe Singleton pour la gestion de l'internationalisation (i18n).
 */
class I18n {
    private static $instance = null;
    private $translations = [];
    private $locale = 'fr';
    private $fallbackLocale = 'fr';

    private function __construct() {
        $this->detectLocale();
        $this->loadTranslations();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Détection de la langue : Paramètre URL > Session > Défaut
     */
    private function detectLocale() {
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en', 'de'])) {
            $this->locale = $_GET['lang'];
            $_SESSION['lang'] = $this->locale;
        } elseif (isset($_SESSION['lang'])) {
            $this->locale = $_SESSION['lang'];
        }
    }

    /**
     * Chargement des fichiers de traduction JSON
     */
    private function loadTranslations() {
        $path = __DIR__ . "/../lang/{$this->locale}.json";
        if (file_exists($path)) {
            $this->translations = json_decode(file_get_contents($path), true) ?? [];
        }

        // Chargement du fallback (langue de secours) si différent de la locale actuelle
        if ($this->locale !== $this->fallbackLocale) {
            $fallbackPath = __DIR__ . "/../lang/{$this->fallbackLocale}.json";
            if (file_exists($fallbackPath)) {
                $fallbackTranslations = json_decode(file_get_contents($fallbackPath), true) ?? [];
                // Fusion des tableaux : la locale actuelle écrase le fallback en cas de doublon
                $this->translations = array_merge($fallbackTranslations, $this->translations);
            }
        }
    }

    /**
     * Traduit une clé donnée et remplace les variables dynamiques
     */
    public function translate($key, $placeholders = []) {
        $text = $this->translations[$key] ?? $key;
        
        foreach ($placeholders as $placeholder => $value) {
            $text = str_replace(":$placeholder", $value, $text);
        }
        
        return $text;
    }

    public function getLocale() {
        return $this->locale;
    }
}

/**
 * Helper global pour faciliter l'appel des traductions dans les vues
 */
function __($key, $placeholders = []) {
    return I18n::getInstance()->translate($key, $placeholders);
}
