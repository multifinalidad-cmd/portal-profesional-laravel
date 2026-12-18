import '@fontsource-variable/nunito';
import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

window.Alpine = Alpine;

Alpine.plugin(collapse);

const CONSENT_COOKIE = 'cookie_consent';
const CONSENT_VERSION = 1;
const CONSENT_DAYS = 180;
const loadedScripts = new Set();

function readConsent() {
    const match = document.cookie.match(new RegExp('(?:^|; )' + CONSENT_COOKIE + '=([^;]*)'));

    if (!match) {
        return null;
    }

    try {
        const value = JSON.parse(decodeURIComponent(match[1]));

        return value && value.v === CONSENT_VERSION ? value : null;
    } catch {
        return null;
    }
}

function scriptConfig() {
    const node = document.getElementById('consent-scripts-config');

    if (!node) {
        return null;
    }

    try {
        return JSON.parse(node.textContent);
    } catch {
        return null;
    }
}

function loadScriptOnce(key, attributes) {
    if (loadedScripts.has(key)) {
        return;
    }

    loadedScripts.add(key);

    const script = document.createElement('script');
    script.async = true;

    Object.entries(attributes).forEach(([name, value]) => {
        script.setAttribute(name, value);
    });

    document.head.appendChild(script);
}

function applyConsent(consent) {
    const config = scriptConfig();

    if (!config || !consent) {
        return;
    }

    if (consent.analytics && config.analytics) {
        window.dataLayer = window.dataLayer || [];
        window.gtag = function gtag() {
            window.dataLayer.push(arguments);
        };
        window.gtag('js', new Date());
        window.gtag('config', config.analytics, { anonymize_ip: true });

        loadScriptOnce('ga4', {
            src: 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(config.analytics),
        });
    } else if (config.analytics) {
        // Retirar el consentimiento detiene la medición en esta misma página.
        window['ga-disable-' + config.analytics] = true;
    }

    if (consent.ads && config.ads) {
        loadScriptOnce('adsense', {
            src: 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client='
                + encodeURIComponent(config.ads),
            crossorigin: 'anonymous',
        });
    }
}

window.CookieConsent = {
    get: readConsent,
    save(preferences) {
        const consent = {
            v: CONSENT_VERSION,
            necessary: true,
            analytics: Boolean(preferences.analytics),
            ads: Boolean(preferences.ads),
            savedAt: new Date().toISOString(),
        };
        const maxAge = CONSENT_DAYS * 24 * 60 * 60;
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';

        document.cookie = `${CONSENT_COOKIE}=${encodeURIComponent(JSON.stringify(consent))}`
            + `; Max-Age=${maxAge}; Path=/; SameSite=Lax${secure}`;

        applyConsent(consent);
        window.dispatchEvent(new CustomEvent('consent-changed', { detail: consent }));

        return consent;
    },
    open() {
        window.dispatchEvent(new CustomEvent('open-cookie-preferences'));
    },
};

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-open-cookie-preferences]');

    if (!trigger) {
        return;
    }

    event.preventDefault();
    window.CookieConsent.open();
});

document.addEventListener('alpine:init', () => {
    Alpine.data('cookieConsent', (options = {}) => ({
        visible: false,
        showPreferences: false,
        analytics: false,
        ads: false,
        hasOptions: Boolean(options.hasOptions),
        init() {
            const consent = readConsent();

            this.visible = this.hasOptions && consent === null;
            this.analytics = consent?.analytics ?? false;
            this.ads = consent?.ads ?? false;

            window.addEventListener('open-cookie-preferences', () => {
                this.visible = true;
                this.showPreferences = true;

                // x-show aplica el display en un ciclo posterior; se espera a
                // que el destino tenga layout antes de mover el foco.
                const focusWhenVisible = () => {
                    if (! this.visible) {
                        return;
                    }

                    const target = this.$refs.analyticsToggle ?? this.$refs.heading;

                    if (target && target.getClientRects().length > 0) {
                        target.focus();
                        return;
                    }

                    requestAnimationFrame(focusWhenVisible);
                };

                requestAnimationFrame(focusWhenVisible);
            });

            applyConsent(consent);
        },
        acceptAll() {
            this.save({ analytics: true, ads: true });
        },
        necessaryOnly() {
            this.save({ analytics: false, ads: false });
        },
        savePreferences() {
            this.save({ analytics: this.analytics, ads: this.ads });
        },
        save(preferences) {
            window.CookieConsent.save(preferences);
            this.analytics = preferences.analytics;
            this.ads = preferences.ads;
            this.showPreferences = false;
            this.visible = false;
        },
    }));
});

Alpine.start();

const revealElements = document.querySelectorAll('[data-reveal]');

if (document.documentElement.classList.contains('reveal-ready') && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -8% 0px' },
    );

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add('is-revealed'));
}
