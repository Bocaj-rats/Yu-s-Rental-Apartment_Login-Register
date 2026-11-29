# Yu's Apartments — Login & Registration System

PHP and MySQL account system for the Yu's Apartments tenant portal.

## Included

- Tenant registration
- Login and logout
- Protected account page
- Profile editing
- Password change
- Password reset
- Password hashing
- PDO prepared statements
- CSRF protection
- Temporary lockout after repeated failed logins
- Activity history
- Responsive layout, keyboard and screen-reader friendly forms
- Live password checklist and confirm-password match

## Folder structure

```text
Yus_Apartments_Login_Register_System/
│
├── assets/
│   ├── css/style.css
│   ├── fonts/            (Big Shoulders, Atkinson Hyperlegible Next, self-hosted)
│   ├── js/app.js
│   └── svg/brand-mark.svg
│
├── figma/                (7 SVG screens plus an import guide)
│
├── includes/
│   ├── facade.php        (the building illustration)
│   ├── ui.php            (field, notice and brand helpers)
│   └── ...
├── config.php
├── database.sql
├── dashboard.php
├── forgot_password.php
├── index.php
├── login.php
├── logout.php
├── profile.php
├── register.php
└── reset_password.php
```

# Run the system in VS Code with XAMPP

## 1. Put the project in htdocs

Extract the ZIP and place the folder here:

```text
C:\xampp\htdocs\Yus_Apartments_Login_Register_System
```

## 2. Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

## 3. Import the database

Open:

```text
http://localhost/phpmyadmin
```

Choose **Import**, select `database.sql`, and run the import.

The database name is:

```text
yus_apartments_auth
```

Tables:

```text
users
password_resets
activity_logs
```

## 4. Open the project in VS Code

In VS Code:

```text
File > Open Folder
```

Open:

```text
C:\xampp\htdocs\Yus_Apartments_Login_Register_System
```

Do not use **Go Live** for PHP. Live Server does not execute PHP.

## 5. Open the site

Use:

```text
http://localhost/Yus_Apartments_Login_Register_System/
```

Register an account first, then sign in.

# Configuration

`config.php` uses the default XAMPP MySQL settings:

```php
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'yus_apartments_auth';
const DB_USER = 'root';
const DB_PASS = '';
```

The expected project URL is:

```php
const APP_URL = 'http://localhost/Yus_Apartments_Login_Register_System';
```

If you rename the project folder, change `APP_URL` to match.

# Password recovery

The local XAMPP setup does not include an email server. When a registered email is entered on the reset-password page, the local version opens the secure reset form directly.

Reset tokens:

- are stored as hashes
- expire after 30 minutes
- can only be used once

When email delivery is added later, set:

```php
const DISPLAY_RESET_LINK = false;
```

and connect the reset link to your mail service.

# Password requirements

Passwords must contain:

- at least 8 characters
- an uppercase letter
- a lowercase letter
- a number

# Design notes

- Sizing: the whole interface scales with the window (the root font size runs from 16px to 22px) and the building illustration always fits, with the road extending sideways.
- Motion: pages cross-fade, the building, logo, top bar and teal band glide between pages, and each page's content rises in once. All of it turns off when the system asks for reduced motion. Cross-page gliding needs Chrome, Edge or Safari 18.2+. Other browsers simply skip it.

- Colors: teal `#1f6f78`, gate yellow `#f2c230`, plaster `#f3f4f1`, ink `#15292d`, error red `#a62d23`. All are CSS variables at the top of `style.css`.
- Type: Big Shoulders for headings, Atkinson Hyperlegible Next for everything else. Both are bundled, so no internet connection is needed.
- The illustration on the sign-in, create-account and reset pages is inline SVG in `includes/facade.php`. Each page sets `$facadeSeed` to change which windows have curtains, louvers or grilles.
- Form fields are rendered by `ui_field()` in `includes/ui.php`, which also wires up error messages for screen readers.
- Figma: drag the SVGs in `figma/` onto a Figma canvas. Read `figma/FIGMA_IMPORT_GUIDE.txt` first, because the two fonts need to be installed on your computer.

# Common issues

## `php` is not recognized in PowerShell

You do not need to run `php index.php` when using XAMPP.

Start Apache and MySQL, then open the localhost URL in your browser.

## Database connection error

Check that:

- MySQL is running
- `database.sql` was imported
- the database is named `yus_apartments_auth`
- the MySQL user is `root`
- the MySQL password is blank unless you changed it

## 404 Not Found

Make sure the folder is located at:

```text
C:\xampp\htdocs\Yus_Apartments_Login_Register_System
```

Then use:

```text
http://localhost/Yus_Apartments_Login_Register_System/
```

## CSS is not loading

Check `APP_URL` in `config.php` and make sure it matches the actual folder name.
