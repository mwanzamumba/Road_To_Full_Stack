# Christ for Life Network (CFL) Church Management System

This project is a PHP 8, Bootstrap 5, and Firebase-based church website and management system for Christ for Life Network.

## Features

- Public website: home, about, ministries, events, sermons, gallery, testimonies, prayer, contact, and donations
- Member portal: register, login, password reset, profile, events, announcements, sermons, event registration
- Admin dashboard: protected Firebase admin login, statistics, collection tables, event creation, donation/prayer/content visibility, CSV summary export
- Firebase integrations: Authentication, Firestore, Storage rules, Cloud Messaging loader
- PHP MVC-style structure with shared routing, layout, security helpers, and admin API examples

## Requirements

- PHP 8.0 or newer
- Apache through XAMPP, Laragon, or Docker
- Composer
- Firebase project with Authentication and Firestore enabled

## Installation

1. Install PHP dependencies:

   ```bash
   composer install
   ```

2. Copy your Firebase service account JSON to:

   ```text
   firebase/serviceAccount.json
   ```

3. Replace the placeholder values in:

   ```text
   firebase/firebase-config.js
   ```

   Make sure `apiKey` is the actual key from Firebase console and not the placeholder value `AIza...REPLACE_ME`.

4. Publish the security rules from:

   ```text
   firebase/firestore.rules
   firebase/storage.rules
   ```

5. Create the first admin user:

   - Register normally through `?p=member/register`
   - In Firestore, edit that user's `Users/{uid}` document and set:

     ```json
     { "role": "admin" }
     ```

6. Run locally with one of these options:

   XAMPP/Laragon:

   - Point Apache document root to this folder
   - Open `/index.php` or the project virtual host

   PHP built-in server:

   ```bash
   php -S localhost:8000 router.php
   ```

   Docker:

   ```bash
   docker compose up
   ```

## Important Security Notes

- Do not commit `firebase/serviceAccount.json`.
- Change `APP_ENV` to `production` in production hosting so PHP errors are not displayed.
- Keep Firebase rules strict before using live donation, prayer, or member data.
- For real donation processing, connect a payment provider or reconcile confirmations manually against official Mobile Money statements.

## Firestore Collections

- `Users`
- `Events`
- `Donations`
- `PrayerRequests`
- `Sermons`
- `Announcements`
- `Gallery`
- `Ministries`
- `ContactMessages`
- `EventRegistrations`

## Project Structure

```text
assets/       CSS and JavaScript
admin/        Admin pages and API endpoints
app/          PHP controllers and models
firebase/     Client config and Firebase rules
includes/     Config, layout, Firebase, security helpers
member/       Member portal pages
pages/        Public website pages
docs/         Additional documentation
```
