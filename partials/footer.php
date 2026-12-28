</article>

<footer>
    Updated <?= htmlspecialchars(trim(file_get_contents(__DIR__ . '/../last_updated.txt'))) ?> -
    <a href="https://samizdat.vjbe.net/2026-08-25-CV-1-2.pdf">Download CV</a> -
    <a href="/copyright" title="CC0: no rights reserved">No rights reserved</a> -
    <a href="/search">Search</a> -
    <a href="/feed" title="Subscribe to new videos and clippings">RSS</a>
    <span class="theme-switch" hidden>- <button type="button"></button></span>
</footer>

<script>
    // Light/dark switch. Hidden without JavaScript; the site then follows the system setting.
    (() => {
        const root = document.documentElement;
        const system = matchMedia('(prefers-color-scheme: dark)');
        const wrap = document.querySelector('.theme-switch');
        const button = wrap.querySelector('button');
        const systemTheme = () => system.matches ? 'dark' : 'light';
        const current = () => root.dataset.theme || systemTheme();
        const label = () => { button.textContent = current() === 'dark' ? 'Light mode' : 'Dark mode'; };

        button.addEventListener('click', () => {
            const next = current() === 'dark' ? 'light' : 'dark';
            // Back to matching the system? Then forget the choice and follow it again.
            const follow = next === systemTheme();
            if (follow) delete root.dataset.theme; else root.dataset.theme = next;
            try {
                if (follow) localStorage.removeItem('theme'); else localStorage.setItem('theme', next);
            } catch {}
            label();
        });
        system.addEventListener('change', label);

        label();
        wrap.hidden = false;
    })();
</script>

</body>
</html>

