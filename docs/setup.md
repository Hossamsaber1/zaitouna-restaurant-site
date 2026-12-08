# Run it locally

```bash
docker compose up -d
# open http://localhost:8080  -> WordPress installer (2 minutes: site title + admin user)
# wp-admin -> Appearance is already the Zaitouna theme (WP_DEFAULT_THEME)
```

The reservation form, theme, fonts and demo images are all inside the image.
Uploads and the SQLite database live in named volumes, so `docker compose pull && up -d` upgrades keep content.

## Editing content in wp-admin

- Any headline, paragraph, price or list item: open the page in the Site Editor and type.
- Any photo (hero, dishes, about): click the image block, Replace.
- Reservation form fields: Contact > Reservation.
- Colors and fonts for the whole site: Site Editor > Styles.
