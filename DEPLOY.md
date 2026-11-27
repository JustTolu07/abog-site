# Deploying ABog (Render + PostgreSQL)

## One-time setup
1. Push the project to GitHub and, in Render, choose **New > Blueprint** and select the repo. `render.yaml` creates the web service (Docker), a PostgreSQL database and a persistent disk for admin uploads.
2. When asked, fill the values marked `sync: false`:
   - `APP_URL` – your public address, e.g. `https://www.abog.com.ng`
   - `ADMIN_EMAIL` / `ADMIN_PASSWORD` – your first admin login (password: 10+ characters)
   - `MAIL_*` – SMTP details so quote requests are emailed to you (Gmail app password, Brevo, Resend SMTP, etc.). Without them requests are still saved in Admin > Quote requests.
3. Deploy. On every start the container runs `migrate --force` (additive only) and `db:seed --force` (creates the admin if missing; adds the demo catalogue only on an empty database). **Nothing is ever wiped.**
4. Open `/admin`, sign in, then change the password under **Account**.

## Day to day
- Add or edit categories and products in Admin. Published products show on `/collections` automatically.
- New enquiries appear under **Quote requests** (and by email if mail is configured). Status, WhatsApp/call buttons and CSV export are there.
- Reset a forgotten admin password from the Render shell: `php artisan make:admin you@example.com NewStrongPassword1`

## Local development
```
composer install && npm install
cp .env.example .env && php artisan key:generate
# set ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
npm run dev   # and: php artisan serve
php artisan test
```

## Backups
The database is PostgreSQL on Render: enable its backups (paid plans) or run `pg_dump` regularly. Uploaded photos live on the persistent disk mounted at `storage/app/public`.
