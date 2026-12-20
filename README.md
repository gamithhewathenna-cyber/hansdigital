# Hans Wickramasinghe website: cPanel version (PHP + MySQL)

The approved design (Ivory, Amber and Espresso), with a database and an admin area.

- **Public site:** Home, Performance Audit (9 questions), Book a Call, Privacy
- **Audit form:** saves every request to MySQL, then emails you and the visitor
- **Admin area** (`/admin`):
  - see, search and filter leads, set their status and add private notes
  - export leads to CSV
  - change the photo, booking link, social links and Google Tag Manager without editing code

Needs PHP 8.0 or newer and MySQL 5.7+ or MariaDB 10.3+. Most cPanel hosts have these.

---

## Install on cPanel (about 15 minutes)

### 1. Create the database
1. cPanel → **MySQL® Databases**.
2. **Create New Database**, for example `hans`. cPanel names it `youraccount_hans`. Write the full name down.
3. **Add New User**, for example `hansuser`, with a strong password (use the Password Generator). Write the full user name and the password down.
4. **Add User To Database**: pick the user and the database, then tick **ALL PRIVILEGES** and click **Make Changes**.

### 2. Import the tables
1. cPanel → **phpMyAdmin**.
2. Click your database (`youraccount_hans`) in the left column.
3. Open the **Import** tab, choose `database.sql` and click **Import**.
4. You should see 4 tables: `audit_leads`, `admin_users`, `site_settings` and `request_log`.

### 3. Upload the files
1. cPanel → **File Manager** → open `public_html`. Use a subfolder if the site lives at a sub-address.
2. **Upload** the zip, right-click it and choose **Extract**.
3. Move everything from inside the `hans-cpanel` folder into `public_html`, including the hidden `.htaccess` files. Tip: in File Manager, **Settings → Show Hidden Files**.

### 4. Edit `includes/config.php`
Open it with **Edit** in File Manager and fill in:

| Setting | What to put |
|---|---|
| `db_name` | Full database name, e.g. `youraccount_hans` |
| `db_user` | Full user name, e.g. `youraccount_hansuser` |
| `db_pass` | The database password from step 1 |
| `mail_to` | Your inbox, where new leads are sent |
| `mail_from` | An email address **on this domain**, e.g. `audit@yourdomain.com.au`. Create it in cPanel → **Email Accounts** first. |
| `secret` | Any long random text (40+ characters) |

Leave `db_host` as `localhost`.

### 5. Create your admin login
1. Visit `https://yourdomain.com.au/admin/setup.php`.
2. Choose a username and a password with at least 10 characters.
3. The setup page locks itself once an admin exists. For extra safety, delete `admin/setup.php` afterwards.

### 6. Finish in the admin area
Log in at `https://yourdomain.com.au/admin/`. In **Site settings**:
- upload Hans's photo (JPG, PNG or WebP; a tall 4:5 photo works best)
- add the Calendly / Google booking link
- add the LinkedIn, Instagram and public email
- add the Google Tag Manager ID and the live website address

### 7. Test it
1. Turn on SSL: cPanel → **SSL/TLS Status** → **Run AutoSSL**. Then remove the `#` from the two "Force HTTPS" lines in `.htaccess`.
2. Fill in the audit on the live site using an email you own.
3. Check three things:
   - the lead appears in the admin area
   - you received the notification email
   - the visitor received the thank-you email

---

## If something doesn't work

- **"Database not ready" in admin:** check the 4 database values in `config.php`, and check that the user has ALL PRIVILEGES on the database (step 1.4).
- **"Email not sent" on a lead:** the lead is still saved. `mail_from` must be a real address on your domain. For better delivery, ask your host to make sure SPF and DKIM are on (cPanel → **Email Deliverability**). Reply to that lead manually from the admin page.
- **Photo upload fails:** set the `assets/uploads` folder permissions to `755`.
- **Blank page:** set `'debug' => true` in `config.php` to see the error. Set it back to `false` afterwards.

## What's where

```
index.php, audit.php, booking.php, privacy.php   Public pages
includes/config.php        Your settings (private, blocked from the web)
includes/bootstrap.php     Database, security and email helpers
includes/header.php, footer.php   Shared page header and footer
includes/questions.php     The audit answers the server accepts
api/audit.php              Receives the audit form
admin/                     Admin area (login, leads, settings, password)
css/style.css              Site design. Palette colours are at the top.
css/admin.css              Admin design
js/                        jQuery, site behaviour, the 9-question audit
assets/uploads/            Uploaded photo (scripts can't run here)
database.sql               MySQL tables (import once)
```

Friendly addresses also work: `/performance-audit`, `/book-a-call` and `/privacy`.

## Security built in
- **Passwords:** stored as bcrypt hashes. Login is limited to 8 attempts per 15 minutes.
- **Admin sessions:** CSRF tokens on every admin form, and you're logged out after 2 hours without activity.
- **Audit form:**
  - every answer is checked against the allowed options
  - limited to 10 requests per 10 minutes per visitor
  - a hidden spam trap field, and only requests from your own website are accepted
- **Database:** all queries use prepared statements, and visitor IP addresses are stored only as hashes.
- **Files:** `config.php` and `database.sql` are blocked from the web, and the uploads folder can't run scripts.
- **CSV export:** protected against spreadsheet formula tricks.

Before launch, review the Privacy page text and confirm the awards and brand names.
