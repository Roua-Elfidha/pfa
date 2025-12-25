import './bootstrap';

import Alpine from 'alpinejs';
import { initI18n, getLanguage } from './i18n';

window.Alpine = Alpine;

Alpine.start();

// Initialize client-side translations
initI18n().then(() => {
    const selector = document.getElementById('languageSwitcher');
    if (selector) {
        const current = getLanguage();
        if (current && selector.value !== current) selector.value = current;
    }
});
