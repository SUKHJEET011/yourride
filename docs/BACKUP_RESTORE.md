# Database backup and restore

Run these commands from a local PowerShell prompt. Store backups outside the public website folder and restrict access: the database may contain customer names, phones, email addresses, and trip details.

## Back up before a migration

```powershell
& 'C:\xampp\mysql\bin\mysqldump.exe' --user=root --single-transaction --routines --triggers white_cab --result-file='C:\Users\HP\Documents\white_cab-before-migration.sql'
```

Check that the file exists and is non-empty before applying a migration. Keep the backup in a protected location. Do not commit it or put it under `htdocs`.

## Restore a backup

Restoring replaces database contents. Stop the web application first and confirm you have selected the intended database and backup file:

```powershell
& 'C:\xampp\mysql\bin\mysql.exe' --user=root --database=white_cab --execute="source C:/Users/HP/Documents/white_cab-before-migration.sql"
```

The migration provided with YourRide is additive and is not expected to require a restore. Keep a fresh backup before future schema changes.
