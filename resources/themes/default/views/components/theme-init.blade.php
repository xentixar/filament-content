<script>
    (function () {
        const storageKey = 'filament-content-appearance';
        const preference = localStorage.getItem(storageKey)
            || @json($fcAppearance->preference());
        const isDark = preference === 'dark'
            || (preference === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

        document.documentElement.dataset.appearance = preference;
        document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
    })();
</script>
