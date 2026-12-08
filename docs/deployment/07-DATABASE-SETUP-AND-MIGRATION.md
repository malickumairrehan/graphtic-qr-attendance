# Database setup and preservation

The application uses PDO with MySQL/MariaDB. This release adds no database migration and does not alter existing tables, columns, indexes, records or QR identifiers.

## New empty installation

Create a database and restricted user using the hosting panel or database administrator. Use the existing installer and `database/schema.sql` only for a new empty database, after reviewing it. Complete the installer once and protect the installer afterward.

## Existing installation

1. Export a verified backup before changing files or configuration.
2. Record database name, host, port, account and current application version.
3. Confirm the required tables already exist with read-only inspection.
4. Update only the protected environment/configuration values needed for the deployment.
5. Do not import the schema, reset the installer, or run destructive SQL over existing data.

Database errors should be shown as safe connection errors. If credentials fail, correct the hosting-panel values; do not change attendance code or grant public database access.
