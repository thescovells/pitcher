# Security Policy

## Reporting a Vulnerability

If you discover a security vulnerability in **Patchwork** (`scovell.xyz/patchwork`), please report it privately rather than opening a public issue:

- **GitHub Security Advisories:** Use the [Report a vulnerability](https://github.com/thescovells/patchwork/security/advisories/new) button on this repository.
- **Contact:** Reach out via [scovell.xyz/help.php?app=patchwork](https://scovell.xyz/help.php?app=patchwork).

Please include a clear description of the issue, steps to reproduce, and potential impact. We aim to acknowledge reports within 72 hours.

## Security Measures

- **Session & Cookie Isolation:** Sessions use `patchwork_session` scoped strictly to `/patchwork/` with `HttpOnly`, `SameSite=Lax`, and `Secure` (over HTTPS).
- **CSRF Protection:** State-changing `POST` forms and JSON API endpoints validate a per-session CSRF token.
- **Parameterized Queries:** All database queries use PDO prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`).
- **Web Server Hardening:** `.htaccess` disables directory indexes, blocks dotfiles (`.git`, `.env`, `.vscode`), internal includes, config/SQL/doc files, and sets `X-Content-Type-Options`, `X-Frame-Options`, and `Referrer-Policy` headers.
