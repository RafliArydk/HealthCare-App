

import Alpine from 'alpinejs';
import * as Turbo from '@hotwired/turbo';

window.Alpine = Alpine;

Alpine.start();

function enableInternalNavigation() {
    document.querySelectorAll('form').forEach((form) => {
        form.dataset.turbo = 'false';
    });

    document.querySelectorAll('a[href]').forEach((link) => {
        if (link.hasAttribute('target') || link.hasAttribute('download') || link.dataset.turbo === 'false') {
            return;
        }

        const destination = new URL(link.href, window.location.href);
        if (destination.origin !== window.location.origin) return;
        if (destination.pathname === window.location.pathname && destination.search === window.location.search) return;

        link.dataset.turbo = 'true';
    });
}

document.addEventListener('turbo:load', enableInternalNavigation);
enableInternalNavigation();
Turbo.start();
