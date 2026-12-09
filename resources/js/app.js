const updateThemeToggleLabels = () => {
    const isDark = document.documentElement.classList.contains('dark');

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-pressed', String(isDark));
        toggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        toggle.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    });
};

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-theme-toggle]');

    if (!toggle) {
        return;
    }

    const appearance = document.documentElement.classList.contains('dark') ? 'light' : 'dark';

    if (window.Flux?.applyAppearance) {
        window.Flux.applyAppearance(appearance);
    } else {
        try {
            window.localStorage.setItem('flux.appearance', appearance);
        } catch {
            // Theme changes still apply for the current page if storage is unavailable.
        }

        document.documentElement.classList.toggle('dark', appearance === 'dark');
    }
});

new MutationObserver(updateThemeToggleLabels).observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class'],
});

updateThemeToggleLabels();