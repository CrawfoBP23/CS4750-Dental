# CS 4750 dental practice — patient module

Existing Cloud SQL database: dental_db. Instance: cs-4750-project-512300:us-east4:cs4750-dental. Do not recreate tables or run old setup scripts. Use synthetic data only.

## Local Windows PowerShell
Install PHP 8.3+ with pdo_mysql and mbstring, Google Cloud CLI, and Cloud SQL Auth Proxy v2. Start the instance in Cloud Console first. Sign in and run `gcloud auth application-default login` with an account having Cloud SQL Client access. In one terminal run:

```powershell
.\cloud-sql-proxy.exe cs-4750-project-512300:us-east4:cs4750-dental --port 3306
```

In a second terminal in this folder:

```powershell
$env:DB_USER='your-db-user'
$env:DB_PASSWORD=Read-Host 'Database password'
$env:DEV_MODE='1'
php -S 127.0.0.1:8000 router.php
```

Open http://127.0.0.1:8000/?page=test-db. The local bypass is only for loopback PHP development. Do not expose this server publicly. Stop the PHP server and proxy when done. Coordinate before stopping Cloud SQL so teammates aren't disconnected.

## GitHub
Create a private empty repository, invite teammates under Settings > Collaborators. In this directory run `git init`, `git add .`, `git commit -m "Add dental app skeleton and patient forms"`, `git branch -M main`, `git remote add origin YOUR_REPO_URL`, `git push -u origin main`. Never commit passwords.

## App Engine deployment (Maya)
Integrate login first. Set `$_SESSION['user_id']` after authentication, regenerate the session ID, implement logout, and agree on permissions. All non-local requests currently fail closed without login. Configure a restricted database user, give the App Engine service account Cloud SQL Client, and supply DB_USER and DB_PASSWORD securely at runtime (prefer Secret Manager integration; not implemented here). For a temporary class deployment, a private untracked deployment YAML with env_variables can be used, but administrators can view those settings; never commit it. Set DB_NAME=dental_db if needed. Use the existing App Engine app in the correct GCP project. Run `gcloud app deploy app.local.yaml --project=cs-4750-project-512300` after copying app.yaml to app.local.yaml and adding the deployment configuration. Verify socket access and PHP extensions. Do not set DEV_MODE in deployment.

## Integration
Router uses an explicit switch allowlist. Maya and Sid should add their routes there. Sid can add form fields in patient-form.php and persistence before commit in patient-save.php. Patient module assumes authenticated staff can edit all patients; group must confirm role policy. Guardian records are not automatically deleted or updated globally because they may be shared; changing details creates a new guardian link, leaving previous guardian rows intact. Existing guardian-as-patient association is not copied to the new guardian. Confirm desired behavior with team. No full patient delete provided because it would cascade to appointments and policies; another group feature must satisfy deletion (removing medical history rows already performs deletes).

## Test checklist (not executed on Cloud SQL)
- Provider list reads existing data.
- Create synthetic adult with no guardian and optional fields empty.
- Create minor with guardian, two allergies and two conditions.
- Edit name, provider and medical history; remove an allergy and verify database rows.
- Edit minor birth date to adult; verify MinorPatient link removed, guardian remains.
- Submit invalid email or missing guardian; verify no partial data saved.
- Two separate browser sessions edit different synthetic patients simultaneously after login integration. Same-record edits currently last-save-wins; agree whether optimistic locking is needed.
- Verify restricted account permissions, CSRF rejection, unauthorized access denial.
- Confirm constraints/triggers using SHOW TRIGGERS and information_schema in the actual instance.

## Limitations
Not connected to or tested against the live database. No changes made to GCP or GitHub. Login, insurance, other group features, secret management and DB user privileges require integration. PHP syntax checked locally only.
