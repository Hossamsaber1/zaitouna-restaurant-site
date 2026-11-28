# Zaitouna - demo restaurant website

Demo company website from the portfolio of demo company sites by Hossam Saber.
A warm Egyptian restaurant/cafe site, RTL-first, fully editable from the WordPress
admin (text, images, menu, forms), shipped as a single hardened Docker image.

![Homepage preview](docs/mockup.jpg)

Full-page captures: [desktop](docs/screenshot-desktop.jpg) | [mobile](docs/screenshot-mobile.jpg)

## Stack

- **CMS:** WordPress 6.x (block theme, Site Editor) - the client edits any text or image from wp-admin.
- **Database:** SQLite (bundled) - no MySQL container needed for small company sites. On shared hosting with MySQL available, standard WordPress works too; the theme is database-agnostic.
- **Forms:** Contact Form 7 (bundled, auto-seeded reservation form).
- **Proxy:** Caddy 2 - automatic HTTPS, security headers, gzip.
- **CI:** GitHub Actions builds the image and gates on a Trivy scan (fails on HIGH/CRITICAL).

## Run it locally

```bash
docker compose up -d
# open http://localhost:8080  -> WordPress installer (2 minutes: site title + admin user)
# wp-admin -> Appearance is already the Zaitouna theme (WP_DEFAULT_THEME)
```

The reservation form, theme, fonts and demo images are all inside the image.
Uploads and the SQLite database live in named volumes, so `docker compose pull && up -d` upgrades keep content.

## Run it on a VPS (auto-HTTPS)

```bash
DOMAIN=zaitouna.example.com HTTP_PORT=80 docker compose up -d
```

Point the domain's A record at the server first; Caddy issues the certificate itself.

## Security

- Automatic HTTPS + HSTS-ready headers (Caddy), CSP, nosniff, frame, referrer and permissions policies.
- Login rate limiting (5 tries / 15 min), neutral login errors, XML-RPC off, author-enumeration blocked (mu-plugin).
- `DISALLOW_FILE_EDIT`, minor core auto-updates, non-public database directory, no directory indexes.
- Trivy scan gate in CI; image rebuilt on every push.
- Fonts are bundled locally (no third-party requests / GDPR-friendly).

## Editing content (what the client does in wp-admin)

- Any headline, paragraph, price or list item: open the page in the Site Editor and type.
- Any photo (hero, dishes, about): click the image block, Replace.
- Reservation form fields: Contact > Reservation.
- Colors and fonts for the whole site: Site Editor > Styles.

## Project layout

```
wp-content/themes/zaitouna/   block theme (templates, patterns, CSS, fonts)
wp-content/mu-plugins/        security hardening + CF7 bootstrap
Dockerfile                    single-image build (WP + SQLite + CF7 + theme)
docker-compose.yml, Caddyfile full stack with auto-HTTPS
.github/workflows/ci.yml      build + Trivy security gate
docs/                         screenshots
```

## For clients: who pays for hosting?

The client pays the host directly; we set everything up and hand over
admin access plus a written guide. See `docs/DEPLOY-hostinger.md` for the
standard Hostinger-style setup we deliver (shared hosting or VPS).
