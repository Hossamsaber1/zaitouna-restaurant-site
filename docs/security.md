# Security

- Automatic HTTPS + HSTS-ready headers (Caddy), CSP, nosniff, frame, referrer and permissions policies.
- Login rate limiting (5 tries / 15 min), neutral login errors, XML-RPC off, author-enumeration blocked (mu-plugin).
- `DISALLOW_FILE_EDIT`, minor core auto-updates, non-public database directory, no directory indexes.
- Trivy scan gate in CI; image rebuilt on every push.
- Fonts are bundled locally (no third-party requests / GDPR-friendly).
