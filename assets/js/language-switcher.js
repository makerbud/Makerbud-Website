/**
 * Language Switcher JavaScript
 * Handles browser locale detection and language switching
 */

(function() {
    'use strict';

    // Cookie helpers
    function setCookie(name, value, days) {
        var expires = new Date(Date.now() + days * 864e5).toUTCString();
        document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires + '; path=/';
    }

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : null;
    }

    // Browser locale detection
    function detectBrowserLocale() {
        const browserLang = navigator.language || navigator.userLanguage;
        return browserLang.substring(0, 2);
    }

    // Get language from URL parameter
    function getUrlLanguage() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('lang');
    }

    // Set language on page load
    document.addEventListener('DOMContentLoaded', function() {
        const currentLang = makerbudData.currentLang || getUrlLanguage() || getCookie('makerbud_lang') || detectBrowserLocale();
        
        // Persist language in both cookie and localStorage
        setCookie('makerbud_lang', currentLang, 365);
        localStorage.setItem('makerbud_lang', currentLang);
        
        // Update language switcher UI
        updateLanguageSwitcher(currentLang);
        
        // Apply translations
        applyTranslations(currentLang);
    });

    // Apply translations to page
    function applyTranslations(lang) {
        const translations = makerbudData.translations[lang] || makerbudData.translations.en;
        
        // Update elements with data-translate attribute
        document.querySelectorAll('[data-translate]').forEach(el => {
            const key = el.getAttribute('data-translate');
            if (translations[key]) {
                if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                    el.placeholder = translations[key];
                } else {
                    el.textContent = translations[key];
                }
            }
        });
        
        // Update elements with data-translate-placeholder attribute
        document.querySelectorAll('[data-translate-placeholder]').forEach(el => {
            const key = el.getAttribute('data-translate-placeholder');
            if (translations[key]) {
                el.placeholder = translations[key];
            }
        });
    }

    // Update language switcher active state
    function updateLanguageSwitcher(lang) {
        document.querySelectorAll('.language-switcher a').forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').includes(`lang=${lang}`)) {
                link.classList.add('active');
            }
        });
    }

    // Handle language switch clicks
    document.querySelectorAll('.language-switcher a').forEach(link => {
        link.addEventListener('click', function(e) {
            const newLang = this.getAttribute('href').match(/lang=(en|es)/)[1];
            setCookie('makerbud_lang', newLang, 365);
            localStorage.setItem('makerbud_lang', newLang);
            
            // If logged in, save to user meta via AJAX
            if (makerbudData.isLoggedIn) {
                const formData = new FormData();
                formData.append('action', 'save_user_language');
                formData.append('lang', newLang);
                formData.append('nonce', makerbudData.nonce);
                
                fetch(makerbudData.ajaxUrl, {
                    method: 'POST',
                    body: formData
                }).catch(error => {
                    console.error('Error saving language preference:', error);
                });
            }
        });
    });

    // Expose functions globally for potential use
    window.makerbudLanguage = {
        detectBrowserLocale: detectBrowserLocale,
        applyTranslations: applyTranslations,
        updateLanguageSwitcher: updateLanguageSwitcher
    };

})();
