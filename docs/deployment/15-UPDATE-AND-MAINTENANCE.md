# Update and maintenance

Before every update, record the version from `VERSION`, back up the database and application/uploads, and review the code diff. Never deploy an update that requires a schema change without an explicit migration plan and approval.

After deployment run:

```text
php scripts/check_requirements.php
php scripts/diagnose_assets.php
```

Then test login/roles, person photos, QR profile and ID card, kiosk scan, duplicate handling, Time In/Time Out, reports/exports, API authorization, mobile access, backup and restore visibility. Monitor logs for safe errors without exposing secrets. Remove temporary diagnostic access if the hosting policy requires it.
