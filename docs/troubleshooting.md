# Troubleshooting

## The first page is the WordPress installer

That is the first run: pick a site title and an admin user, two minutes. The theme is already the
default (`WP_DEFAULT_THEME`), so the site looks finished as soon as the installer completes.

## No HTTPS locally

`DOMAIN` is unset, so Caddy serves plain HTTP on `${HTTP_PORT:-8080}`. Set `DOMAIN` to get a
certificate, and point the domain's A record at the server before the first start - Caddy asks
Let's Encrypt as soon as it comes up, and a domain that does not resolve yet burns a rate-limited
attempt.

## Ports 80 and 443 are taken

The Caddy service publishes both. On a machine already running a web server, stop it or change
`HTTP_PORT` for local work; the 443 mapping is what a real deployment needs.

## Content disappeared after a rebuild

Uploads and the SQLite database live in the named volumes `wp_uploads` and `wp_db`. A normal
`docker compose pull && up -d` keeps them; `docker compose down -v` deletes them, and that is
the one command that loses the site's content.

## Theme changes do not show up

The theme is baked into the image (`build: .`). After editing anything under `wp-content/`,
rebuild: `docker compose up -d --build`.

## CI fails on the Trivy scan

That is the gate: the build fails on HIGH or CRITICAL findings. Read the finding before
downgrading anything - the base image is the usual place it comes from.

## The client wants MySQL

The theme is database-agnostic and standard WordPress works on shared hosting with MySQL; SQLite
is bundled here so a small site needs no separate database container.
