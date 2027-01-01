(function () {
    'use strict';

    var renderQueued = false;

    window.renderLucideIcons = function () {
        if (!window.lucide || renderQueued) return;

        renderQueued = true;
        window.requestAnimationFrame(function () {
            renderQueued = false;

            document.querySelectorAll('[data-lucide]').forEach(function (element) {
                var iconName = element.getAttribute('data-lucide') || '';
                var exportName = iconName.split('-').map(function (part) {
                    return part.charAt(0).toUpperCase() + part.slice(1);
                }).join('');

                if (!window.lucide.icons || !window.lucide.icons[exportName]) {
                    element.setAttribute('data-lucide', 'circle');
                }
            });

            window.lucide.createIcons();
        });
    };

    document.addEventListener('DOMContentLoaded', window.renderLucideIcons);

    if (window.MutationObserver) {
        new MutationObserver(function (mutations) {
            var hasNewIcon = mutations.some(function (mutation) {
                return Array.prototype.some.call(mutation.addedNodes, function (node) {
                    if (node.nodeType !== 1) return false;
                    if (node.matches && node.matches('i[data-lucide], span[data-lucide], em[data-lucide]')) return true;
                    return node.querySelector && node.querySelector('i[data-lucide], span[data-lucide], em[data-lucide]');
                });
            });

            if (hasNewIcon) window.renderLucideIcons();
        }).observe(document.documentElement, { childList: true, subtree: true });
    }
})();
