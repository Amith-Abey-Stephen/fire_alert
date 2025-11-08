# FireAlert - Real-time IoT Fire & Gas Monitoring (Skeleton)

This repository contains a PHP + MySQL + Firebase RTDB skeleton for the FireAlert system with Tailwind UI styling.

Quick setup:

1. Place this folder in your webroot or configure your server such that `/fire-alert/public` is web-accessible.
2. Create a MySQL database and import `sql/schema.sql`. Update DB credentials in `src/config.php`.
3. Set `FIREBASE_URL` in `src/config.php` to your Firebase Realtime Database base URL (e.g. https://your-app.firebaseio.com).
4. Visit `/fire-alert/public/login.php` and login with `admin@example.com` / `admin123` (or create your own user in DB).

Notes and next steps:
- Tailwind is included via CDN for simplicity. For production, build Tailwind locally.
- Firebase interactions are simple REST reads; consider server-side polling or WebSockets for production.
- This is a starter scaffold — add CSRF protection, input validation, and more robust error handling before production.
