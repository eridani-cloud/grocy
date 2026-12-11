# Eridani fork

Grocy with the Eridani "larder" theme. Branch `eridani` tracks an upstream release tag.

- `public/css/eridani.css` — the theme (tokens + overrides), loaded after `grocy.css`
- `public/css/grocy_night_mode.css` — replaced: night mode is now a token swap
- `public/fonts/eridani/` — Fraunces, Hanken Grotesk, JetBrains Mono (OFL)
- `views/layout/default.blade.php` — loads the theme, wordmark instead of logo, drops Roboto
- `views/login.blade.php` — themed login card

Image: `Dockerfile.eridani` overlays those files on the linuxserver image.
Deployed from `eridani-base-deployments/guppi/grocy`.

Updating upstream: rebase `eridani` onto the new tag, bump `BASE` in `Dockerfile.eridani`.
