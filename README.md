# Blossom Ladies Hostel

Website and admin panel for BLOSSOM Ladies Hostel, built on CodeIgniter 4.7.6, PHP 8.5 and MariaDB 12.3 LTS.

## Requirements

- PHP 8.2 or later (developed on 8.5) with `intl`, `mbstring`, `mysqli`, `fileinfo` and `gd`
- MariaDB or MySQL (developed on MariaDB 12.3 LTS)

CodeIgniter is included in `system/`, so Composer is not needed.

## Running on the development computer

PHP 8.5 and MariaDB 12.3 are installed beside the older versions, which are unchanged.

1. Start MariaDB 12.3 (port 3307) and leave the window open. It is not a Windows
   service, so do this again after a restart:

   ```
   D:\Development\MariaDB123\start-mariadb.cmd
   ```

2. In the project folder, create the tables and starting content (first time only):

   ```
   D:\Development\PHP85\php.exe spark migrate
   D:\Development\PHP85\php.exe spark db:seed HostelSeeder
   ```

   There is no default admin: the first visit to `/admin/login` asks you to register one (username, email, password). Registration closes once an account exists.

3. Start the site:

   ```
   D:\Development\PHP85\php.exe spark serve --port 8090
   ```

   - Website: http://localhost:8090/
   - Admin panel: http://localhost:8090/admin/login

Forgot the password? Use **Forgot password?** on the sign-in page; it emails a reset link (needs the `email.*` settings from `.env.example` in `.env`). Without email, run `D:\Development\PHP85\php.exe spark admin:password admin`.

## Setting up on another computer

Create a database and a database user, copy `.env.example` to `.env`, enter the
connection details, then run `php spark migrate` and `php spark db:seed HostelSeeder`.

## What the admin panel manages

| Menu | Changes on the website |
|---|---|
| Rooms & Availability | Cards on **Our Rooms** |
| Photos | Home pictures and **Gallery** |
| Website text | Text on every page, contact details and map link |
| Change Password | Admin sign in |

The customer website has no sign-in form and no LOGIN button. The admin panel is part
of the same site: add `/admin` to the website address to sign in. To show a LOGIN
button in the website header, set `$showLoginButton = true` in
`app/Config/SiteContent.php`.

## Going live

- Point the web server's document root at `public/`.
- In `.env`, set `app.baseURL` to the real address, keep `CI_ENVIRONMENT = production`,
  and set `app.forceGlobalSecureRequests = true` once HTTPS works.
- Make `writable/` and `public/uploads/gallery/` writable by the web server.
- Use the same PHP and database versions on the host where possible.

## Credits

Fonts in `public/assets/fonts` (Bebas Neue, Carlito, Libre Franklin) are under the
SIL Open Font License; see the `OFL-*.txt` files beside them.
