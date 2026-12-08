# Stack

- **CMS:** WordPress 6.x (block theme, Site Editor) - the client edits any text or image from wp-admin.
- **Database:** SQLite (bundled) - no MySQL container needed for small company sites. On shared hosting with MySQL available, standard WordPress works too; the theme is database-agnostic.
- **Forms:** Contact Form 7 (bundled, auto-seeded reservation form).
- **Proxy:** Caddy 2 - automatic HTTPS, security headers, gzip.
- **CI:** GitHub Actions builds the image and gates on a Trivy scan (fails on HIGH/CRITICAL).

## Project layout

```
wp-content/themes/zaitouna/   block theme (templates, patterns, CSS, fonts)
wp-content/mu-plugins/        security hardening + CF7 bootstrap
Dockerfile                    single-image build (WP + SQLite + CF7 + theme)
docker-compose.yml, Caddyfile full stack with auto-HTTPS
.github/workflows/ci.yml      build + Trivy security gate
docs/                         screenshots
```
