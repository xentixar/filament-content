<style>
    [data-theme="light"] {
        color-scheme: light;
        --page: #f9f9f7;
        --surface: #ffffff;
        --text: #111827;
        --muted: #6b7280;
        --border: #e5e7eb;
        --link: #111827;
        --content-link: #2563eb;
        --code: #f3f4f6;
        --accent: #facc15;
        --accent-text: #111827;
        --placeholder: #e5e7eb;
    }

    [data-theme="dark"] {
        color-scheme: dark;
        --page: #0f0f0f;
        --surface: #1a1a1a;
        --text: #f9fafb;
        --muted: #9ca3af;
        --border: #374151;
        --link: #f9fafb;
        --content-link: #60a5fa;
        --code: #262626;
        --accent: #eab308;
        --accent-text: #111827;
        --placeholder: #262626;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        font: 16px/1.6 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
        color: var(--text);
        background: var(--page);
        -webkit-font-smoothing: antialiased;
    }

    a { color: var(--link); text-decoration: none; }
    a:hover { text-decoration: underline; }

    .container {
        width: min(100% - 2rem, 44rem);
        margin: 0 auto;
    }

    .container--wide {
        width: min(100% - 2rem, 72rem);
    }

    /* Header */
    .site-header {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
    }

    .site-header__inner {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 1rem;
        padding: 1.125rem 0;
    }

    @media (max-width: 48rem) {
        .site-header__inner {
            grid-template-columns: 1fr auto;
            grid-template-areas:
                "logo actions"
                "nav nav";
        }

        .site-logo { grid-area: logo; }
        .site-nav { grid-area: nav; justify-content: center; }
        .site-header__actions { grid-area: actions; justify-self: end; }
    }

    .site-logo {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text);
        text-decoration: none;
        letter-spacing: -0.02em;
    }

    .site-logo:hover { text-decoration: none; }

    .site-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1.75rem;
        flex-wrap: wrap;
    }

    .site-nav a {
        color: var(--muted);
        font-size: 0.9375rem;
        font-weight: 500;
        text-decoration: none;
    }

    .site-nav a:hover,
    .site-nav a.is-active { color: var(--text); text-decoration: none; }

    .site-header__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.625rem;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        font: inherit;
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1;
        border-radius: 0.625rem;
        padding: 0.625rem 1rem;
        border: 0;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn:hover { text-decoration: none; }

    .btn--dark {
        background: var(--text);
        color: var(--surface);
    }

    .btn--dark:hover { opacity: 0.9; }

    .theme-pills {
        display: inline-flex;
        border: 1px solid var(--border);
        border-radius: 0.625rem;
        overflow: hidden;
        background: var(--page);
    }

    .theme-pills form { margin: 0; }

    .theme-pill {
        border: 0;
        border-right: 1px solid var(--border);
        background: transparent;
        color: var(--muted);
        font: inherit;
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.45rem 0.5rem;
        cursor: pointer;
    }

    .theme-pill:last-child { border-right: 0; }
    .theme-pill.is-active { background: var(--surface); color: var(--text); }

    /* Main */
    main { padding-bottom: 0; }

    .blog-hero {
        padding: 3.5rem 0 2.5rem;
        text-align: center;
    }

    .blog-hero__title {
        margin: 0 0 1rem;
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.03em;
        max-width: 20ch;
        margin-inline: auto;
    }

    .blog-hero__subtitle {
        margin: 0 auto;
        max-width: 42ch;
        color: var(--muted);
        font-size: 1.0625rem;
        line-height: 1.6;
    }

    .archive-hero {
        padding: 3rem 0 2.5rem;
        text-align: center;
    }

    .archive-hero__inner {
        display: grid;
        gap: 0.875rem;
        justify-items: center;
    }

    .archive-hero__eyebrow {
        margin: 0;
        color: var(--muted);
        font-size: 0.8125rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .archive-hero__title {
        margin: 0;
        font-size: clamp(1.75rem, 4vw, 2.75rem);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.03em;
        max-width: 24ch;
    }

    .archive-hero__subtitle {
        margin: 0;
        max-width: 46ch;
        color: var(--muted);
        font-size: 1.0625rem;
        line-height: 1.6;
    }

    .archive-hero__meta {
        margin: 0;
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border: 1px solid var(--border);
        border-radius: 9999px;
        background: var(--surface);
        color: var(--text);
        font-size: 0.8125rem;
        font-weight: 600;
    }

    .archive-hero__below {
        width: min(100%, 36rem);
        margin-top: 0.5rem;
    }

    .search-bar {
        display: flex;
        align-items: stretch;
        gap: 0.625rem;
        width: 100%;
        padding: 0.375rem;
        border: 1px solid var(--border);
        border-radius: 0.875rem;
        background: var(--surface);
        box-shadow: 0 1px 2px color-mix(in srgb, var(--text) 4%, transparent);
    }

    .search-bar__input {
        flex: 1;
        min-width: 0;
        border: 0;
        background: transparent;
        font: inherit;
        font-size: 1rem;
        color: var(--text);
        padding: 0.75rem 0.875rem;
    }

    .search-bar__input:focus {
        outline: none;
    }

    .search-bar:focus-within {
        outline: 2px solid color-mix(in srgb, var(--text) 12%, transparent);
        outline-offset: 2px;
    }

    .search-bar__button {
        flex-shrink: 0;
        border-radius: 0.625rem;
    }

    .empty-state {
        display: grid;
        gap: 0.75rem;
        justify-items: center;
        text-align: center;
        padding: 3rem 1.5rem;
        border: 1px dashed var(--border);
        border-radius: 1rem;
        background: var(--surface);
    }

    .empty-state__title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .empty-state__text {
        margin: 0;
        max-width: 36ch;
        color: var(--muted);
        font-size: 0.9375rem;
        line-height: 1.6;
    }

    .blog-main { padding-bottom: 4rem; }

    .section { margin-bottom: 3.5rem; }

    .section__label {
        margin: 0 0 1.25rem;
        font-size: 1.125rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .section__title {
        margin: 0 0 1.5rem;
        font-size: 1.375rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    /* Featured post */
    .post-featured {
        display: grid;
        gap: 1.5rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        padding: 1rem;
        overflow: hidden;
    }

    @media (min-width: 56rem) {
        .post-featured {
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
            align-items: stretch;
            padding: 1.25rem;
            gap: 2rem;
        }
    }

    .post-featured__image {
        display: block;
        border-radius: 0.75rem;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        background: var(--placeholder);
    }

    .post-featured__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .post-featured__body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0.5rem 0.25rem;
    }

    @media (min-width: 56rem) {
        .post-featured__body { padding: 1rem 0.5rem; }
    }

    .post-meta {
        margin: 0 0 0.75rem;
        color: var(--muted);
        font-size: 0.875rem;
    }

    .post-meta__sep { margin: 0 0.35rem; }

    .post-featured__title {
        margin: 0 0 0.875rem;
        font-size: clamp(1.375rem, 3vw, 1.75rem);
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.025em;
    }

    .post-featured__title a { color: var(--text); text-decoration: none; }
    .post-featured__title a:hover { text-decoration: underline; }

    .post-featured__excerpt {
        margin: 0 0 1.25rem;
        color: var(--muted);
        font-size: 1rem;
        line-height: 1.65;
    }

    .post-featured__footer {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-top: auto;
    }

    .post-featured__arrow {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border: 1px solid var(--border);
        border-radius: 9999px;
        color: var(--text);
        background: var(--surface);
    }

    .post-featured__arrow:hover { text-decoration: none; border-color: var(--text); }

    /* Post grid */
    .post-grid {
        display: grid;
        gap: 2rem;
        grid-template-columns: 1fr;
    }

    @media (min-width: 40rem) {
        .post-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (min-width: 64rem) {
        .post-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    .post-card {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .post-card__image {
        display: block;
        border-radius: 0.875rem;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        background: var(--placeholder);
        border: 1px solid var(--border);
    }

    .post-card__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .post-card__image--placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
    }

    .post-card__title {
        margin: 0 0 0.5rem;
        font-size: 1.125rem;
        font-weight: 700;
        line-height: 1.35;
        letter-spacing: -0.02em;
    }

    .post-card__title a { color: var(--text); text-decoration: none; }
    .post-card__title a:hover { text-decoration: underline; }

    .post-card__excerpt {
        margin: 0 0 0.875rem;
        color: var(--muted);
        font-size: 0.9375rem;
        line-height: 1.6;
    }

    .tag-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .tag {
        display: inline-block;
        padding: 0.3rem 0.75rem;
        border: 1px solid var(--border);
        border-radius: 9999px;
        background: var(--surface);
        color: var(--text);
        font-size: 0.8125rem;
        font-weight: 500;
        text-decoration: none;
    }

    a.tag:hover { border-color: var(--text); text-decoration: none; }

    .status-badge {
        display: inline-block;
        margin: 0 0 0.875rem;
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        background: var(--code);
        color: var(--muted);
        font-size: 0.8125rem;
        font-weight: 500;
    }

    /* Pagination */
    .pager {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 2.5rem;
    }

    .pager__btn {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.5rem 0.875rem;
        border: 1px solid var(--border);
        border-radius: 0.625rem;
        background: var(--surface);
        color: var(--text);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
    }

    .pager__btn:hover { text-decoration: none; border-color: var(--text); }

    .pager__btn.is-disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    .pager__nums {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .pager__num,
    .pager__dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.5rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--muted);
        text-decoration: none;
    }

    .pager__num {
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text);
    }

    .pager__num:hover { text-decoration: none; border-color: var(--text); }

    .pager__num.is-active {
        background: var(--text);
        border-color: var(--text);
        color: var(--surface);
    }

    /* Newsletter */
    .newsletter {
        background: var(--accent);
        color: var(--accent-text);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .newsletter::before,
    .newsletter::after {
        content: "";
        position: absolute;
        width: 4rem;
        height: 4rem;
        background: var(--accent-text);
        opacity: 0.08;
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
    }

    .newsletter::before { top: 1.5rem; left: 5%; transform: rotate(-12deg); }
    .newsletter::after { bottom: 1rem; right: 8%; transform: rotate(18deg); }

    .newsletter__inner { position: relative; z-index: 1; }

    .newsletter__content {
        max-width: 32rem;
        margin: 0 auto;
        text-align: center;
    }

    .newsletter__title {
        margin: 0 0 0.75rem;
        font-size: clamp(1.5rem, 4vw, 2rem);
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .newsletter__text {
        margin: 0 0 1.5rem;
        font-size: 1rem;
        line-height: 1.6;
        opacity: 0.85;
    }

    .newsletter__form {
        display: flex;
        flex-wrap: wrap;
        gap: 0.625rem;
        justify-content: center;
    }

    .newsletter__input {
        flex: 1 1 14rem;
        max-width: 20rem;
        font: inherit;
        font-size: 0.9375rem;
        padding: 0.75rem 1rem;
        border: 0;
        border-radius: 0.625rem;
        background: var(--surface);
        color: var(--text);
    }

    .newsletter__input:focus {
        outline: 2px solid color-mix(in srgb, var(--accent-text) 25%, transparent);
        outline-offset: 2px;
    }

    .newsletter__note {
        flex: 1 0 100%;
        margin: 0;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .newsletter__error {
        margin: 0.75rem 0 0;
        font-size: 0.875rem;
        font-weight: 500;
        color: #991b1b;
    }

    .newsletter__input.is-invalid {
        outline: 2px solid #dc2626;
        outline-offset: 1px;
    }

    /* Footer */
    .site-footer {
        background: var(--surface);
        border-top: 1px solid var(--border);
        padding: 3rem 0 1.5rem;
    }

    .site-footer__grid {
        display: grid;
        gap: 2rem;
        grid-template-columns: 1fr;
        margin-bottom: 2rem;
    }

    @media (min-width: 48rem) {
        .site-footer__grid { grid-template-columns: 2fr 1fr 1fr; }
    }

    .site-footer__about {
        margin: 0.75rem 0 0;
        color: var(--muted);
        font-size: 0.9375rem;
        line-height: 1.6;
        max-width: 28ch;
    }

    .site-footer__heading {
        margin: 0 0 0.875rem;
        font-size: 0.875rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .site-footer__links ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.5rem;
    }

    .site-footer__links a {
        color: var(--muted);
        font-size: 0.9375rem;
        text-decoration: none;
    }

    .site-footer__links a:hover { color: var(--text); text-decoration: none; }

    .site-footer__bottom {
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
        text-align: center;
        color: var(--muted);
        font-size: 0.8125rem;
    }

    .site-footer__bottom p { margin: 0; }

    /* Article / misc pages */
    .page-heading {
        margin: 0 0 1.5rem;
        font-size: clamp(1.75rem, 4vw, 2.25rem);
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .article-page { padding: 2.5rem 0 4rem; }

    .article h1 {
        margin: 0 0 0.75rem;
        font-size: clamp(1.75rem, 4vw, 2.5rem);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .article-meta {
        margin: 0;
        color: var(--muted);
        font-size: 0.875rem;
    }

    .badge-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .featured-image {
        margin: 1.75rem 0;
        border-radius: 0.875rem;
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .featured-image img { display: block; width: 100%; height: auto; }

    .article-lead {
        margin: 1rem 0 1.5rem;
        color: var(--muted);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    .article__content--with-toc {
        display: grid;
        gap: 1.5rem;
        align-items: start;
    }

    @media (min-width: 64rem) {
        .article__content--with-toc {
            grid-template-columns: minmax(0, 1fr) 15.5rem;
            gap: 3rem;
        }

        .article__content--with-toc .post-body {
            grid-column: 1;
            min-width: 0;
        }

        .article__content--with-toc .toc {
            grid-column: 2;
            grid-row: 1;
            position: sticky;
            top: 1.5rem;
            max-height: calc(100vh - 1.5rem);
        }
    }

    @media (max-width: 63.99rem) {
        .article__content--with-toc .toc {
            order: -1;
            padding: 1rem;
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            background: var(--surface);
        }

        .article__content--with-toc .toc__item a {
            margin-left: 0;
            padding-left: 0;
            border-left: none;
        }

        .article__content--with-toc .toc__item a.is-active {
            font-weight: 600;
        }

        .article__content--with-toc .toc__item--h3 a,
        .article__content--with-toc .toc__item--h4 a {
            padding-left: 0.75rem;
        }
    }

    .toc {
        padding-left: 1.25rem;
        border-left: 1px solid var(--border);
        max-height: 100vh;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: var(--border) transparent;
    }

    .toc::-webkit-scrollbar { width: 4px; }
    .toc::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 9999px;
    }

    .toc__title {
        margin: 0 0 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--muted);
    }

    .toc__list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.125rem;
    }

    .toc__item a {
        display: block;
        color: var(--muted);
        font-size: 0.8125rem;
        line-height: 1.45;
        text-decoration: none;
        padding: 0.3rem 0;
        border-left: 2px solid transparent;
        margin-left: -1.25rem;
        padding-left: calc(1.25rem - 2px);
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .toc__item a:hover {
        color: var(--text);
        text-decoration: none;
    }

    .toc__item a.is-active {
        color: var(--text);
        border-left-color: var(--text);
        font-weight: 500;
        text-decoration: none;
    }

    .toc__item--h3 a { padding-left: calc(1.25rem + 0.625rem - 2px); }
    .toc__item--h4 a { padding-left: calc(1.25rem + 1.25rem - 2px); font-size: 0.75rem; }
    .toc__item--h5 a { padding-left: calc(1.25rem + 1.875rem - 2px); font-size: 0.75rem; }
    .toc__item--h6 a { padding-left: calc(1.25rem + 2.5rem - 2px); font-size: 0.75rem; }

    .post-body { font-size: 1.0625rem; line-height: 1.75; }
    .post-body > :first-child { margin-top: 0; }
    .post-body > :last-child { margin-bottom: 0; }
    .post-body h2, .post-body h3, .post-body h4, .post-body h5, .post-body h6 { margin: 1.75rem 0 0.65rem; line-height: 1.3; font-weight: 700; scroll-margin-top: 1.5rem; }
    .post-body p, .post-body ul, .post-body ol, .post-body blockquote, .post-body pre { margin: 0 0 1.15rem; }
    .post-body a {
        color: var(--content-link);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .post-body a:hover { color: var(--content-link); opacity: 0.85; }
    .post-body span.color { color: var(--color); }
    [data-theme="dark"] .post-body span.color { color: var(--dark-color, var(--color)); }
    .post-body blockquote { padding-left: 1rem; border-left: 3px solid var(--border); color: var(--muted); }
    .post-body pre, .post-body code { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 0.875em; }
    .post-body pre { padding: 1rem; overflow-x: auto; border-radius: 0.625rem; background: var(--code); border: 1px solid var(--border); }
    .post-body img { max-width: 100%; height: auto; border-radius: 0.625rem; }
    .post-body figure { margin: 1.25rem 0; }
    .post-body figcaption { margin-top: 0.5rem; color: var(--muted); font-size: 0.875rem; text-align: center; }
    .post-body table { width: 100%; border-collapse: collapse; margin: 1.25rem 0; font-size: 0.9375rem; }
    .post-body th, .post-body td { border: 1px solid var(--border); padding: 0.5rem 0.75rem; text-align: left; vertical-align: top; }
    .post-body th { background: var(--code); font-weight: 600; }
    .post-body ul, .post-body ol { padding-left: 1.25rem; }

    .muted { color: var(--muted); }

    .back-link {
        display: inline-block;
        margin-top: 2rem;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .search-form input,
    .input,
    .textarea {
        font: inherit;
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.625rem;
        padding: 0.625rem 0.875rem;
    }

    .search-form input:focus,
    .input:focus,
    .textarea:focus {
        outline: 2px solid color-mix(in srgb, var(--text) 15%, transparent);
        outline-offset: 1px;
    }

    .panel {
        padding: 1.75rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.875rem;
    }

    .author-section {
        margin-top: 2.5rem;
        padding-top: 2.5rem;
        border-top: 1px solid var(--border);
    }

    .author-section__heading {
        margin: 0 0 0.75rem;
        font-size: 1.125rem;
        font-weight: 700;
    }

    .author-section__card {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .author-section__avatar {
        flex-shrink: 0;
        display: grid;
        place-items: center;
        width: 3rem;
        height: 3rem;
        border-radius: 9999px;
        background: var(--code);
        border: 1px solid var(--border);
        font-size: 0.875rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .author-section__name {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .author-section__bio {
        margin: 0.5rem 0 0;
        color: var(--muted);
        line-height: 1.6;
    }

    .comments {
        margin-top: 2.5rem;
        padding-top: 2.5rem;
        border-top: 1px solid var(--border);
    }

    .comments h2 { margin: 0 0 1rem; font-size: 1.125rem; font-weight: 700; }
    .comment { padding: 0.875rem 0; border-bottom: 1px solid var(--border); }
    .comment:last-of-type { border-bottom: 0; }

    .comment-form,
    .form-stack {
        display: grid;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .comment-form label,
    .form-stack label {
        display: grid;
        gap: 0.35rem;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .button {
        width: fit-content;
        font: inherit;
        font-weight: 600;
        color: var(--surface);
        background: var(--text);
        border: 0;
        border-radius: 0.625rem;
        padding: 0.625rem 1rem;
        cursor: pointer;
    }

    .form-error { margin: 0; color: #dc2626; font-size: 0.875rem; }
    [data-theme="dark"] .form-error { color: #f87171; }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
</style>
