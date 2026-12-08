# Client hosting setup guide (Hostinger-style)

This is the standard hosting setup delivered as a paid service with every site.
The client pays the hosting company directly (we never mark up hosting); we do
the setup, the migration, the security and the handover.

Two supported routes. We recommend **Route A** for small company sites and
**Route B** when the client expects high traffic or wants Docker.

---

## Route A - shared hosting (hPanel/cPanel, e.g. Hostinger Premium/Business)

Best for: brochure and small business sites, lowest cost (~$3/mo).

1. **Account & domain**: client buys the plan and domain in their own name
   (their email, their card). We get delegated access (hPanel "Share Access")
   or work over a call.
2. **WordPress install**: Auto Installer, latest WP, force HTTPS (free Let's
   Encrypt from hPanel), PHP 8.3.
3. **Theme upload**: zip `wp-content/themes/zaitouna` and upload under
   Appearance > Themes > Add New > Upload. Activate.
4. **Plugins**: install Contact Form 7 from the directory (free). The
   reservation form auto-seeds on first page load (see `mu-plugins/zaitouna-bootstrap.php`;
   mu-plugins upload via File Manager to `wp-content/mu-plugins/`).
5. **Content**: import the demo content or let the client edit live; every
   text and image is editable from the Site Editor.
6. **Security checklist**:
   - free SSL on + "Force HTTPS"
   - strong admin password (generated), username NOT "admin"
   - WordPress auto-updates on (hPanel setting)
   - disable file editing: `define('DISALLOW_FILE_EDIT', true);` in wp-config
   - Cloudflare (free) in front if the client wants DDoS/cache protection
7. **Handover**: short recorded video + PDF: how to edit text/images, how to
   add a dish, where forms arrive, renewal dates for domain and hosting.

## Route B - VPS with Docker (e.g. Hostinger KVM 1, ~$5/mo)

Best for: clients who want isolated, reproducible deployments or several sites.

1. **VPS**: client orders the VPS (Ubuntu 24.04), adds our SSH key.
2. **Base hardening**: non-root user, SSH keys only, UFW (80/443/22), automatic
   security updates, fail2ban.
3. **Deploy**:
   ```bash
   git clone <this repo> && cd zaitouna
   DOMAIN=client-domain.com HTTP_PORT=80 docker compose up -d
   ```
4. **HTTPS**: Caddy issues and renews the certificate automatically.
5. **Backups**: nightly snapshot of the `wp_uploads` + `wp_db` volumes to
   object storage (script included on request), plus provider weekly snapshot.
6. **Monitoring**: free UptimeRobot watch on the domain; we get alerted before
   the client notices.
7. **Handover**: same as Route A plus a one-page "how updates reach your site"
   note (push to `main` -> CI builds + scans -> we deploy).

---

## What the client gets in both routes

- Site live on their own domain, on infrastructure in their name.
- Admin training video (Arabic), edit-anything CMS access.
- 30 days of free fixes after launch; optional monthly care plan after that.
