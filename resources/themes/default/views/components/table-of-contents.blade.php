<aside class="toc" aria-label="Table of contents" data-toc>
    <p class="toc__title">Contents</p>
    <ul class="toc__list">
        @foreach ($items as $item)
            <li class="toc__item toc__item--h{{ $item['level'] }}">
                <a href="#{{ $item['id'] }}" data-toc-link>{{ $item['text'] }}</a>
            </li>
        @endforeach
    </ul>
</aside>

<script>
    (function () {
        function initTocSpy() {
            const toc = document.querySelector('[data-toc]');

            if (!toc) {
                return;
            }

            const links = Array.from(toc.querySelectorAll('[data-toc-link]'));
            const headings = links
                .map((link) => document.getElementById(link.hash.slice(1)))
                .filter(Boolean);

            if (headings.length === 0) {
                return;
            }

            const setActive = (id) => {
                links.forEach((link) => {
                    link.classList.toggle('is-active', link.hash === `#${id}`);
                });
            };

            const offset = 96;

            const update = () => {
                let active = headings[0].id;

                for (const heading of headings) {
                    if (heading.getBoundingClientRect().top <= offset) {
                        active = heading.id;
                    } else {
                        break;
                    }
                }

                setActive(active);
            };

            update();
            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update, { passive: true });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initTocSpy);
        } else {
            initTocSpy();
        }
    })();
</script>
