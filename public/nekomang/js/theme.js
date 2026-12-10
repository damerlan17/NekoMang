(() => {
    const key = 'nekomang.theme';
    const root = document.documentElement;
    function apply(value) {
        const theme = value === 'light' ? 'light' : 'dark';
        root.dataset.siteTheme = theme;
        document.querySelectorAll('[data-theme-choice]').forEach(select => { select.value = theme; });
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', theme === 'dark' ? '#191613' : '#1a1a2e');
    }
    let initial = 'dark';
    try { initial = localStorage.getItem(key) || initial; } catch {}
    apply(initial);
    document.addEventListener('DOMContentLoaded', () => apply(root.dataset.siteTheme));
    document.addEventListener('change', event => {
        if (!event.target.matches('[data-theme-choice]')) return;
        apply(event.target.value);
        try { localStorage.setItem(key, root.dataset.siteTheme); } catch {}
    });
    window.addEventListener('storage', event => {
        if (event.key === key || event.key === null) apply(event.newValue);
    });
})();
