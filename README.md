# Zaitouna - demo restaurant website

A warm Egyptian restaurant and cafe site, RTL-first, fully editable from the WordPress admin: every headline, price, photo and form field. Shipped as a single hardened Docker image.

![Homepage preview](docs/mockup.jpg)

Part of the portfolio of demo company sites by Hossam Saber.

## Run it in five minutes

```bash
docker compose up -d
```

Open http://localhost:8080 and finish the WordPress installer (site title and an admin user, two
minutes). `wp-admin` already uses the `zaitouna` theme.

On a VPS: `DOMAIN=example.com HTTP_PORT=80 docker compose up -d` gets a certificate from Caddy
once the domain points at the server.

## Docs

| Page | What it covers |
|---|---|
| [docs/architecture.md](docs/architecture.md) | the stack and the project layout |
| [docs/cost.md](docs/cost.md) | who pays for hosting |
| [docs/deploy-hostinger.md](docs/deploy-hostinger.md) | the standard Hostinger-style setup we hand over |
| [docs/deploy.md](docs/deploy.md) | put it on a VPS with automatic HTTPS |
| [docs/overview.md](docs/overview.md) | the demo in one page |
| [docs/security.md](docs/security.md) | what is hardened and how |
| [docs/setup.md](docs/setup.md) | run it locally and edit content |
| [docs/troubleshooting.md](docs/troubleshooting.md) | known problems and what to do about them |
