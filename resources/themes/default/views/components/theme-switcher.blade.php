@if (config('filament-content.appearance.switcher', true))
    <div class="theme-pills" data-theme-switcher>
        @foreach (['light' => 'Light', 'dark' => 'Dark', 'system' => 'Auto'] as $value => $label)
            <form method="post" action="{{ route('filament-content.blog.theme.appearance') }}">
                @csrf
                <input type="hidden" name="appearance" value="{{ $value }}">
                <button
                    type="submit"
                    class="theme-pill"
                    data-appearance="{{ $value }}"
                    aria-label="{{ $label }} theme"
                >{{ $label }}</button>
            </form>
        @endforeach
    </div>

    <script>
        (function () {
            const key = 'filament-content-appearance';

            function applyTheme(preference) {
                const isDark = preference === 'dark'
                    || (preference === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

                document.documentElement.dataset.appearance = preference;
                document.documentElement.dataset.theme = isDark ? 'dark' : 'light';

                document.querySelectorAll('[data-theme-switcher] [data-appearance]').forEach((button) => {
                    button.classList.toggle('is-active', button.dataset.appearance === preference);
                });
            }

            const preference = localStorage.getItem(key) || document.documentElement.dataset.appearance || 'system';
            applyTheme(preference);

            document.querySelectorAll('[data-theme-switcher] form').forEach((form) => {
                form.addEventListener('submit', () => {
                    localStorage.setItem(key, form.querySelector('input[name="appearance"]').value);
                });
            });

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                if ((localStorage.getItem(key) || 'system') === 'system') {
                    applyTheme('system');
                }
            });
        })();
    </script>
@endif
