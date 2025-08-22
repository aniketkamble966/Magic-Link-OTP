# Laravel Auth Challenge – Magic Link & OTP (API-only)

This is a **lean, API-first** implementation matching the brief. It focuses on clean Laravel code, correctness, UX parity for the steps, and security basics. No views are required.

## Endpoints

### Common / Invite
- `POST /api/invite` — body: `{ email, first_name, last_name }`
  - Creates an *invitation* and emails a magic link (Mailhog/SMTP). Generic success to avoid leaking existence.

### Flow 1 – Magic Link
- `GET /api/magic-link/user?token={token}`
  - Validates token. On success: creates/fetches user, returns limited profile + **short-lived API token** used as `Authorization: Bearer <token>` for next calls.

### Flow 2 – Email + OTP
- `GET /api/verify-email?email=` — checks invite exists, returns limited user profile.
- `GET /api/send-otp?email=` — generates + emails OTP (6 digits).
- `GET /api/verify-otp?email=&code=` — verifies OTP and returns **short-lived API token**.

### Authenticated (use `Authorization: Bearer <token>`)
- `POST /api/user/profile` — body: `{ password, dob, contact_number, confirmation_flag }`
- `GET /api/wellness-interests`
- `POST /api/wellness-interests` — body: `{ "interest_ids": [1,2] }`
- `GET /api/wellbeing-pillars`
- `POST /api/wellbeing-pillars` — body: `{ "pillar_ids": [1,2,3] }` (exactly **3** required).

## Setup (Laravel 11, PHP 8.2+, MySQL 8/SQLite)

1. Create a fresh Laravel 11 app.
2. Copy the contents of this folder into your app (merge directories).
3. Register the middleware alias by ensuring `app/Http/Kernel.php` contains:

```php
protected $middlewareAliases = [
    // ...
    'token.auth' => \App\Http\Middleware\TokenAuth::class,
];
```

4. Configure `.env` mail to Mailhog or your SMTP.
5. Run:
```bash
php artisan migrate
php artisan db:seed
```
6. Use Postman with the included collection in `postman/collection.json`.

## Decisions & Notes

- **No user existence leak**: Invite + magic link returns generic success.
- **Single-use magic link**: stored as sha256; consumed on use.
- **Simple API auth**: custom short-lived token table (`user_tokens`) to keep setup minimal (no Sanctum breeze needed).
- **OTP**: hashed, 5 max attempts, 10-minute expiry.
- **Password policy**: uses `Password::defaults()` (min 8 + uncompromised if configured).
- **Seeders**: interests + pillars for GET endpoints.
- **Tests**: a couple of happy-path checks. Expand as needed.

## Postman

Import `postman/collection.json` and use variable `{{base_url}}` pointing at your dev server. For authenticated requests, set `Authorization: Bearer <token>` you receive from magic link or OTP verify.

## Screenshots

Add screenshots of email previews and sample API responses (per the README requirement).

---

> Tip: For a quick demo locally, Mailhog is awesome: run it and set `MAIL_HOST=mailhog`, `MAIL_PORT=1025` in `.env`.
