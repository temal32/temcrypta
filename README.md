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

---

**Date:** February 8, 2026

**Changes completed in the latest update (UI/Design reliability pass):**

1. Improved desktop layout stability in `css/style.css` by replacing fixed-height shell behavior with dynamic viewport-safe sizing (`100dvh`), flex-safe `min-height: 0` handling, better header wrapping, and modal overflow protection.
2. Improved desktop usability and accessibility in `css/style.css` with stronger focus-visible states, safer message/conversation overflow handling, and reduced-motion support for users who prefer less animation.
3. Improved landing-page responsiveness in `landing.css` by removing the tiny-screen nav disappearance issue, making the hero animation block fully shrink-safe, and adding focus-visible plus reduced-motion behavior.
4. Improved mobile UI reliability and readability in `mobile/css/mobile-style.css` with dynamic viewport handling (`100dvh`), better long-text wrapping, consistent focus-visible styles, and reduced-motion support.
5. Improved desktop chat reliability in `js/app.js` by hardening `escapeHtml(...)`, keeping polling active in no-key/invalid-key states, and improving conversation filtering behavior.
6. Improved mobile chat reliability in `mobile/js/mobile-app.js` by adding robust composer state control (`setComposerState(...)`), hardening `escapeHtml(...)`, and making toast cleanup resilient to race conditions.
7. Improved mobile profile and auth toast reliability in `mobile/js/mobile-profile.js`, `mobile/login.php`, and `mobile/register.php` by sanitizing toast text and guarding DOM removal operations.
8. Improved desktop profile status rendering safety in `js/profile.js` by escaping dynamic password status text before injecting into the DOM.
9. Standardized icon rendering consistency in legal pages by aligning Font Awesome version usage in `privacy-policy.php` and `terms-of-use.php`.
