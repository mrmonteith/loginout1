### Project Overview

**loginout1** is a minimal PHP authentication example that demonstrates a secure, easy-to-follow login / registration / logout flow using PDO, password hashing, and session-based access control. It’s intended as a small starter project you can extend for learning or a lightweight app.

---
# auth-starter

**auth-starter** is a minimal PHP authentication example demonstrating a clear login, registration, and logout flow using PDO, secure password hashing, and session‑based access control. It’s a compact starter you can extend for learning or a lightweight app.

---

### Included files and project structure

**Top level**
- **`register.php`** — user registration handler and form  
- **`login.php`** — login form and authentication handler  
- **`logout.php`** — clears session and redirects to login  
- **`dashboard.php`** — protected page that requires authentication  
- **`README.md`** — project documentation  
- **`LICENSE`** or **`LICENSE.txt`** — license file

**Includes**
- **`includes/config.php`** — database and app settings (do not commit)  
- **`includes/config.example.php`** — example config to copy and edit  
- **`includes/auth.php`** — include that enforces authentication for protected pages

**Classes**
- **`includes/classes/database.class.php`** — PDO connection helper  
- **`includes/classes/user.class.php`** — authentication logic (`login`, `logout`, `isLoggedIn`)

**Example tree**
```text
/auth-starter
├─ register.php
├─ login.php
├─ logout.php
├─ dashboard.php
├─ README.md
└─ includes
   ├─ config.php
   ├─ config.example.php
   ├─ auth.php
   └─ classes
      ├─ database.class.php
      └─ user.class.php
```

---

### Requirements and quick setup

**Requirements**
- **PHP 7.4+** recommended PHP 8.x  
- **PDO** with MySQL driver `pdo_mysql`  
- **MySQL** or **MariaDB** server  
- Web server such as Apache, Nginx, or the built‑in PHP server for testing

**Quick setup**
1. **Copy the repo into your web root**
```bash
sudo cp -r /path/to/auth-starter /var/www/auth-starter
```
2. **Create the database table**
```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
3. **Create your config**
```bash
cp includes/config.example.php includes/config.php
# then edit includes/config.php with DB credentials
```
4. **Enable PDO MySQL and restart PHP**
```bash
# Debian Ubuntu example
sudo apt-get update
sudo apt-get install php-mysql
sudo systemctl restart apache2
```
5. **Set safe permissions**
```bash
sudo chown -R www-data:www-data /var/www/auth-starter
sudo find /var/www/auth-starter -type d -exec chmod 755 {} \;
sudo find /var/www/auth-starter -type f -exec chmod 644 {} \;
sudo chmod 600 /var/www/auth-starter/includes/config.php
```
6. **Open the app**
```
http://localhost/auth-starter/register.php
```

---

### How it works and recommended usage

**Authentication flow**
- **Registration** uses `password_hash()` to store a secure hash in the `users.password` column.  
- **Login** fetches the user by username and uses `password_verify()` to validate the password. On success the app sets `$_SESSION['user_id']` and `$_SESSION['username']`.  
- **Protected pages** include `includes/auth.php` or call `User::isLoggedIn()` to enforce authentication.  
- **Logout** clears the session and cookies, then redirects to `login.php`.

**Protect a page**
Add this at the top of any page you want protected:
```php
require_once __DIR__ . '/includes/auth.php';
```

**Keep secrets out of VCS**
- Add `/includes/config.php` to `.gitignore` and instruct contributors to copy `config.example.php` to `config.php`.

---

### Security recommendations and troubleshooting

**Security best practices**
- **Always** use `password_hash()` and `password_verify()` for passwords.  
- Serve the site over **HTTPS** in production.  
- Move `includes/config.php` outside the webroot if possible.  
- Add **CSRF protection** for all forms (session token + hidden input).  
- Set secure session cookie parameters in production:
```php
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => 'yourdomain.com',
  'secure' => true,
  'httponly' => true,
  'samesite' => 'Lax'
]);
```
- Use prepared statements for all DB queries.  
- Add rate limiting or account lockout for repeated failed logins.

**Common troubleshooting**
- **could not find driver** — enable `pdo_mysql` and restart PHP.  
- **Blank page or headers already sent** — ensure no output before `session_start()` or `header()` calls.  
- **Permissions errors** — ensure web server user can read files; do not make config world writable.  
- **Duplicate username/email on register** — check for SQL error code `23000` and show a friendly message.

---

### Extras and license

**Suggested additions**
- `.gitignore` example:
```text
/includes/config.php
/.env
/vendor
*.log
.idea
```
- Add a `.env.example` or `includes/config.example.php` with placeholders for DB credentials.  
- Consider adding a password reset flow, email verification, roles and permissions, and unit tests.

**License**
- Add an **MIT** license file if you want a permissive license.

---

If you want, I can generate the `.gitignore`, a ready `.env.example`, or a password reset scaffold as ready‑to‑paste files for your repo. Which one should I create first?
### What’s included

- **`register.php`** — user registration (stores hashed passwords)  
- **`login.php`** — login form and authentication handler  
- **`logout.php`** — clears session and redirects to login  
- **`dashboard.php`** — protected page (requires authentication)  
- **`includes/`**
  - **`config.php`** — database and app settings
  - **`classes/database.class.php`** — PDO connection helper
  - **`classes/user.class.php`** — authentication logic (`login`, `logout`, `isLoggedIn`)
  - **`auth.php`** — small include that enforces authentication for protected pages

---

### Requirements

- **PHP 7.4+** (or PHP 8.x recommended)  
- **PDO extension** with MySQL driver (`pdo_mysql`)  
- **MySQL** (or MariaDB) server  
- Web server (Apache, Nginx, built-in PHP server for testing)

---

### Quick setup

1. **Clone or copy the project** into your web root (e.g., `/var/www/loginout1`).

2. **Create the database table** (run in MySQL):

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

3. **Edit `includes/config.php`** with your DB credentials:

```php
define("DB_HOST", "127.0.0.1");
define("DB_NAME", "your_db_name");
define("DB_USER", "your_db_user");
define("DB_PASS", "your_db_password");
define("APP_ENV", "development");
define("APP_DEBUG", true);
```

4. **Ensure PDO MySQL is enabled**:

```bash
# Debian/Ubuntu
sudo apt-get update
sudo apt-get install php-mysql
sudo systemctl restart apache2   # or php-fpm service if used
```

5. **Set file permissions** so the web server can read the files (do not make config world-writable).

6. **Open the app** in your browser:
```
http://localhost/loginout1/register.php
```
Register a user, then log in at `login.php`. Visit `dashboard.php` to confirm protection.

---

### How it works (high level)

- **Registration** uses `password_hash()` to store a secure hash in the `users.password` column.  
- **Login** fetches the user by username and uses `password_verify()` to validate the password. On success it sets `$_SESSION['user_id']` and `$_SESSION['username']`.  
- **Protected pages** include `includes/auth.php` (or check `User::isLoggedIn()`), which starts the session and redirects unauthenticated visitors to `login.php`.  
- **Logout** clears the session and cookies, then redirects to `login.php`.

---

### Recommended file usage

- Add `require_once __DIR__ . '/includes/auth.php';` at the top of any page you want protected.  
- Keep `includes/config.php` outside version control (add to `.gitignore`).

---

### Security recommendations

- **Always** use `password_hash()` / `password_verify()` for passwords.  
- Serve the site over **HTTPS** in production.  
- Move `includes/config.php` outside the webroot if possible.  
- Add **CSRF protection** for forms (token in session + hidden input).  
- Set secure session cookie parameters in production:
```php
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => 'yourdomain.com',
  'secure' => true,
  'httponly' => true,
  'samesite' => 'Lax'
]);
```
- Use prepared statements (already used in the project) to prevent SQL injection.  
- Add rate limiting or account lockout for repeated failed logins if exposing to the public internet.

---

### Troubleshooting

- **“could not find driver”** — enable `pdo_mysql` (install `php-mysql`) and restart your web server / PHP-FPM.  
- **Blank page or headers already sent** — ensure no output (spaces/newlines) before `session_start()` or `header()` calls. Use `ob_start()` only if necessary.  
- **Permissions errors** — ensure web server user can read project files; do not make config writable by everyone.  
- **Duplicate username/email on register** — check for SQL error code `23000` (unique constraint) and show a friendly message.

---

### Project structure (example)

```
/loginout1
├─ dashboard.php
├─ login.php
├─ logout.php
├─ register.php
├─ README.md
└─ includes
   ├─ config.php
   ├─ auth.php
   └─ classes
      ├─ database.class.php
      └─ user.class.php
```

---

### Extending this project

- Add **email verification** and password reset flows.  
- Add **roles/permissions** for admin vs regular users.  
- Replace plain HTML with a templating system or a frontend framework.  
- Add logging and monitoring for security events.

---

### License

Use whatever license you prefer. For a permissive option, add an **MIT** license file.

---

### Final notes

This project is intentionally small and focused on the core authentication flow. It’s a good base for learning or for building a small app — keep security best practices in mind as you extend it. If you want, I can generate a `.gitignore`, a sample `.env` loader, or a password-reset scaffold next.