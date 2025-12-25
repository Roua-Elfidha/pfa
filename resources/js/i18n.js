import fr from './lang/fr.json';
import de from './lang/de.json';

const I18N_STORAGE_KEY = 'app.lang';
const DICTIONARIES = { fr, de };

async function loadDictionary(languageCode) {
    const supported = ['fr', 'de'];
    const lang = supported.includes(languageCode) ? languageCode : 'fr';
    return DICTIONARIES[lang] || fr;
}

function getCurrentLanguage() {
    const fromStorage = localStorage.getItem(I18N_STORAGE_KEY);
    if (fromStorage) return fromStorage;
    const navigatorLang = (navigator.language || 'fr').slice(0, 2);
    return ['fr', 'de'].includes(navigatorLang) ? navigatorLang : 'fr';
}

async function applyTranslations(languageCode) {
    const dictionary = await loadDictionary(languageCode);
    document.querySelectorAll('[data-i18n]')
        .forEach((el) => {
            const key = el.getAttribute('data-i18n');
            if (!key) return;
            const translated = dictionary[key];
            if (translated == null) return;
            const tag = el.tagName;
            if ((tag === 'INPUT' || tag === 'TEXTAREA') && 'placeholder' in el) {
                el.placeholder = translated;
                return;
            }
            if (typeof translated === 'string' && translated.indexOf('<') !== -1) {
                el.innerHTML = translated;
            } else {
                el.textContent = translated;
            }
        });

    // Update html lang attribute
    const html = document.documentElement;
    if (html) html.setAttribute('lang', languageCode);
}

export async function initI18n() {
    const current = getCurrentLanguage();
    await applyTranslations(current);

    // Bind selector if present
    document.addEventListener('change', (e) => {
        const target = e.target;
        if (target && target.matches('#languageSwitcher')) {
            const lang = target.value;
            localStorage.setItem(I18N_STORAGE_KEY, lang);
            applyTranslations(lang);
        }
    });
}

export function setLanguage(lang) {
    localStorage.setItem(I18N_STORAGE_KEY, lang);
    return applyTranslations(lang);
}

export function getLanguage() {
    return getCurrentLanguage();
}

