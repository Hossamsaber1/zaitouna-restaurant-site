# Run it on a VPS

```bash
DOMAIN=zaitouna.example.com HTTP_PORT=80 docker compose up -d
```

Point the domain's A record at the server first; Caddy issues the certificate itself.
