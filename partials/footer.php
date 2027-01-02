</article>

<footer>
    Updated <?= htmlspecialchars(trim(file_get_contents(__DIR__ . '/../last_updated.txt'))) ?> -
    <a href="https://samizdat.vjbe.net/2026-08-25-CV-1-2.pdf">Download CV</a> -
    <a href="/copyright" title="CC0: no rights reserved">No rights reserved</a> -
    <a href="/search">Search</a> -
    <a href="/feed" title="Subscribe to new videos and clippings">RSS</a> -
    <a href="mailto:victor@azmanov.net">victor@azmanov.net</a> -
    <a class="github-link" href="https://github.com/veazmanov" rel="me" title="GitHub" aria-label="veazmanov on GitHub"><?php include __DIR__ . "/github-icon.php"; ?> veazmanov</a>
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
            theme.set(follow ? null : next);
            theme.apply();
            label();
        });
        system.addEventListener('change', label);
        // Back button: the choice may have changed on another page
        addEventListener('pageshow', () => { theme.apply(); label(); });

        label();
        wrap.hidden = false;
    })();
</script>

</body>
</html>

