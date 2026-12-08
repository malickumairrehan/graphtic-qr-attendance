# Deployment file inventory

| Source | Purpose | Deploy? | Public? | Notes |
|---|---|---:|---:|---|
| `app/` | PHP controllers, services, models and views | Yes | No | Keep outside the document root when possible. |
| `config/` | Application configuration | Yes | No | Never expose secrets. |
| `public/index.php` | Main web entry point and API router | Yes | Yes | Document root entry point. |
| `public/kiosk.php` | Public kiosk entry point | Yes | Yes | Protect with existing kiosk controls. |
| `public/install.php`, `public/setup.php` | Installation/setup flow | Only when required | Limited | Lock/protect after initialization. |
| `public/assets/` | GraphTick logo, CSS, JavaScript, fonts, manifest and service worker | Yes | Yes | Includes local vendor assets required by the UI. |
| `public/uploads/` | Existing uploaded photos/assets | Yes | Depends | Preserve names/paths and protect private content according to current rules. |
| `storage/` | Existing runtime files, backups/logs as applicable | Yes | No | Keep outside public access. |
| `vendor/` | Composer runtime dependencies | Yes | No | Upload a verified production install if Composer is unavailable on host. |
| `composer.json`, `composer.lock` | Dependency definitions/lock | Yes for deployment process | No | Use them to reproduce `vendor/`. |
| `database/schema.sql` | New-install schema reference | Only for installer/new DB | No | Never import over an existing populated DB without review. |
| `.env.example` | Safe configuration template | Optional | No | Dummy values only. |
| `.env` | Real secrets/configuration | Server only | Never | Keep outside public root; never commit/upload publicly. |
| `public/backups/` or SQL dumps | Database backups | No | Never | Store outside the web root. |
| `.git/`, `.agents/`, logs, temp files | Development/internal data | No | Never | Exclude from production upload. |
| `docs/`, `scripts/` | Deployment guidance and diagnostics | Optional | No | Keep privately or deploy scripts only when approved. |
| `private/developer/` | Seakumb Digital developer notice and checksum | Private backup only | Never | Keep outside `public/`; verify the checksum and restore only with administrator approval. |
| `private/DEPLOYMENT-EXCLUSIONS.md`, `private/.htaccess`, `private/web.config` | Private-file deployment policy and defense-in-depth access rules | Private backup only | Never | Preferred protection is a document root pointing to `public/`; test provider rules. |

## Download list

Official sources are listed in [system requirements](01-SYSTEM-REQUIREMENTS.md). A provider with PHP, extensions, MySQL and Composer already installed does not require local installation of every tool. Production needs the runtime and dependencies; an administrator's computer needs only the tools used for its chosen workflow.

## Upload rule

Prefer repository source outside the public root and expose only `public/`. If the provider forces a single public directory, use its documented protection rules for `.env`, `app/`, `config/`, `storage/` and `database/`; do not assume a web-server deny rule exists until tested.

