# Private deployment exclusions

The following paths must not be copied into the public web document root or exposed through application routes, downloads, APIs, the installer or kiosk:

- `private/`
- `.env`
- `.git/`
- database dumps and `public/backups/*.sql`
- logs, temporary files, private keys and credentials

The preferred web-server document root is the repository's `public/` directory. If a hosting provider requires the repository itself to sit under a web root, configure an explicit deny rule for `private/`, `.env`, `.git/`, `storage/`, `database/` and other non-public paths, then test the denial. A missing or unsupported access-control rule is a deployment warning, not a reason to expose these files.

The canonical developer notice is `private/developer/SEAKUMB_DIGITAL_DEVELOPER_NOTICE.md`. Include it in private backups and restore it from version control or a protected backup after verifying its checksum.
