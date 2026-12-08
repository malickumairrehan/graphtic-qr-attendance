# Backup, restore and rollback

Before an update, back up both application files and the database. Store backups outside the public document root and protect them separately.

The existing administrator settings include SQL backup/restore controls. Use them only with an authorized administrator and a reviewed backup. Keep an independent provider/database backup as well.

## Safe update

1. Record the current version and `.env` values without publishing secrets.
2. Export the database and copy the application/uploads/storage directories.
3. Deploy code to a staging copy where possible.
4. Run requirements, asset diagnostics and workflow checks.
5. Keep the previous code backup available until login, images, QR, attendance, API, kiosk and reports pass.

## Rollback

Restore the previous application files and configuration first. Do not restore an old database over a newer live database unless an administrator approves a reviewed recovery plan. Preserve the latest database backup for investigation. Never use a destructive reset command as a rollback.
