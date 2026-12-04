# RiderHub — Database Connection & Schema Documentation

**Project:** RiderHub (Smart Ride-Hailing & Express Parcel Delivery Platform — Misamis Oriental)  
**Live Application:** https://riderhub.online  
**Live API:** https://api.riderhub.online  
**Live Masked Database Viewer (Admin Only):** https://riderhub.online/admin/database  
**Admin Demo Account (for Instructor / Evaluator):** Email: `admin@riderhub.test` | Password: `password` *(Sign in at https://riderhub.online/login)*  
**Repository:** https://github.com/drixizll/riderhub  

---

## 1. Database Infrastructure & Connection Architecture

- **DBMS:** MySQL / MariaDB (Production on Repohive Cloud; SQLite/MySQL for local development & automated PHPUnit testing)
- **ORM & Migrations:** Laravel 10 Eloquent ORM with 26 versioned migrations (`database/migrations/`)
- **Security Practice:** Raw database credentials are stored strictly in server-side `.env` variables and never committed to Git. Sensitive fields (`password`, `remember_token`, `api_token`, and encrypted `platform_settings.value`) are masked in the Admin Live Database Viewer.

### Environment Configuration (`.env`)

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=riderhub
DB_USERNAME=<configured_on_server>
DB_PASSWORD=<configured_on_server>
```

### Local Setup & Verification

```bash
php artisan migrate --seed
php artisan test
```

---

## 2. Entity-Relationship Overview

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "books (customer_id)"
    USERS ||--o{ BOOKINGS : "fulfills (rider_id)"
    BOOKINGS ||--o| PAYMENTS : "has payment"
    BOOKINGS ||--o{ BOOKING_MESSAGES : "has chat/voice messages"
    BOOKINGS ||--o| BOOKING_RATINGS : "has rating & tip"
    USERS ||--o{ RIDER_LOCATIONS : "broadcasts GPS"
    USERS ||--o{ USER_REPORTS : "files / receives reports"
    USERS ||--o{ NOTIFICATIONS : "receives alerts"
    USERS ||--o{ AUDIT_LOGS : "records admin actions"
```

---

## 3. Core Database Tables

| Table | Purpose | Key Columns & Relationships |
| :--- | :--- | :--- |
| `users` | Customers, Riders & Admins | `id`, `name`, `email`, `email_verified_at`, `password` (bcrypt), `role` (`customer`/`rider`/`admin`), `phone`, `gender`, `municipality`, `profile_photo_path`, `is_online`, `rider_status` (KYC), `vehicle_model`, `plate_number`, `license_photo_path`, `last_seen_at`, `is_suspended`, `api_token` |
| `bookings` | Ride & Parcel Delivery Orders | `id`, `customer_id` → `users.id`, `rider_id` → `users.id`, `type` (`ride`/`delivery`), `pickup_address`, `pickup_lat`, `pickup_lng`, `dropoff_address`, `dropoff_lat`, `dropoff_lng`, `distance_km`, `fare`, `promo_code`, `discount_amount`, `payment_method` (`cash`/`online`), `status` (`pending`/`accepted`/`picked_up`/`completed`/`cancelled`), `recipient_name`, `recipient_phone`, `proof_of_delivery_path`, `scheduled_at`, `cancel_reason`, `deleted_at` (soft deletes) |
| `payments` | Cash & PayMongo Transactions | `id`, `booking_id` → `bookings.id`, `amount`, `method`, `status` (`pending`/`paid`/`failed`/`expired`), `paymongo_checkout_session_id`, `paymongo_checkout_url`, `paid_at` |
| `booking_messages` | In-Trip Messenger (Text, Photo & Voice) | `id`, `booking_id` → `bookings.id`, `sender_id` → `users.id`, `body`, `image_path`, `audio_path`, `read_at` |
| `booking_ratings` | Rider Reviews & Custom Tips | `id`, `booking_id` → `bookings.id`, `customer_id` → `users.id`, `rider_id` → `users.id`, `rating` (1–5), `tip_amount`, `comment` |
| `rider_locations` | Live Rider GPS Telemetry | `id`, `rider_id` → `users.id`, `booking_id` → `bookings.id`, `lat`, `lng`, `recorded_at` |
| `user_reports` | Anti-Troll Moderation (3-Strike Auto-Suspend) | `id`, `booking_id`, `reporter_id` → `users.id`, `reported_user_id` → `users.id`, `reason`, `details`, `status` (`pending`/`action_taken`/`dismissed`) |
| `platform_settings` | Encrypted Runtime Gateway Keys | `key` (`google_client_id`, `google_client_secret`, `paymongo_secret_key`, `paymongo_webhook_secret`), `value` (AES-256 Laravel `Crypt`) |
| `notifications` | In-App & Gmail Alert History | `id`, `notifiable_type`, `notifiable_id`, `type`, `data` (JSON), `read_at` |
| `audit_logs` | Administrative Accountability Trail | `id`, `actor_id` → `users.id`, `action`, `target_type`, `target_id`, `metadata` |
| `cache` / `jobs` | Rate Limiting, OTPs & Background Queues | Standard Laravel `cache`, `cache_locks`, `jobs`, `failed_jobs` |

---

## 4. Direct Source Links

- **All Migrations (26 files):** https://github.com/drixizll/riderhub/tree/main/database/migrations
- **Eloquent Models:** https://github.com/drixizll/riderhub/tree/main/app/Models
- **Database Seeders & Factories:** https://github.com/drixizll/riderhub/tree/main/database
- **Automated Test Suite (94 tests / 418 assertions):** https://github.com/drixizll/riderhub/tree/main/tests
