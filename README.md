# Laravel Auth Challenge – Magic Link & OTP (API-only)

## Endpoints

### Common / Invite
- `POST /api/invite` — body: `{ email, first_name, last_name }`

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

