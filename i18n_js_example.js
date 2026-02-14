/**
 * Utilitaire d'internationalisation (i18n) utilisant jQuery.
 * Les traductions sont chargées via AJAX depuis les fichiers JSON.
 */
const I18n = {
    locale: 'fr',
    translations: {},

    /**
     * Initialise le système i18n et charge les traductions.
     * @param {string} locale 
     */
    init: function(locale) {
        this.locale = locale;
        // Retourne la promesse jQuery pour permettre l'utilisation de .done()
        return $.getJSON(`/lang/${this.locale}.json`, (data) => {
            this.translations = data;
        });
    },

    /**
     * Traduit une clé avec remplacement optionnel de variables.
     * @param {string} key 
     * @param {Object} placeholders 
     * @returns {string}
     */
    t: function(key, placeholders = {}) {
        let text = this.translations[key] || key;
        
        Object.keys(placeholders).forEach(placeholder => {
            text = text.replace(`:${placeholder}`, placeholders[placeholder]);
        });
        
        return text;
    },

    /**
     * Traduit automatiquement tous les éléments possédant l'attribut [data-i18n].
     */
    translatePage: function() {
        $('[data-i18n]').each((index, el) => {
            const key = $(el).data('i18n');
            $(el).text(this.t(key));
        });
    }
};

// Exemple d'utilisation
$(document).ready(function() {
    // La locale actuelle devrait idéalement être injectée par PHP (ex: <body data-lang="fr">)
    const currentLocale = $('body').data('lang') || 'fr';
    
    I18n.init(currentLocale).done(() => {
        // Traduction automatique du DOM
        I18n.translatePage();
        
        // Exemple de traduction manuelle en console
        console.log(I18n.t('welcome_message', { name: 'Utilisateur' }));
    });
});