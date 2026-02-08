# Temcrypta

Temcrypta is a web-based end-to-end encrypted messaging app with desktop and mobile interfaces.

## Tech Stack

- PHP (server-side)
- MySQL (database)
- Vanilla JavaScript (frontend + Web Crypto API)
- HTML/CSS

## Main Features

- User registration and login
- End-to-end encrypted direct/group messaging
- Key generation, import, and export
- Conversation and account management
- Mobile-friendly interface in `mobile/`

## Project Structure

- `api/` - backend API endpoints and shared config
- `js/`, `css/` - desktop frontend assets
- `mobile/` - mobile UI and scripts
- `setup/mysql_setup.sql` - database schema

## Setup (Quick)

1. Create the MySQL database and run `setup/mysql_setup.sql`.
2. Configure database credentials in `api/config.php`.
3. Serve the project with PHP/Apache/Nginx.
4. Open `landing.php` or `login.php`.

---

## Update Log

**Date:** February 8, 2026

**Changes completed in the latest update:**

1. Fixed missing session token helper/runtime issue by adding session utilities in `api/config.php` and wiring session APIs to use `getCurrentSessionToken(false)`.
2. Fixed duplicate `session_start()` notice risk by adding guarded session start logic (`ensureSessionStarted()`).
3. Hardened login against session fixation by adding `session_regenerate_id(true)` in desktop and mobile login flows.
4. Removed backend exception leakage from API/user-facing responses and switched to generic internal-error messages while logging details server-side with `logServerError(...)`.
5. Fixed mobile key-import prompt scope issue in `mobile/index.php` by adding a local import handler (`importPrivateKeyFromPrompt()`) and safe notification fallback.
