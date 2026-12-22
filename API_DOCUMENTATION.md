# Eazy Hospitality — Complete API & Endpoint Technical Documentation

> **Document Version:** 1.0.0  
> **Last Updated:** 2026-10-24  
> **Target Framework:** CodeIgniter 3 (PHP 8.2 compatible)  
> **Backend Architecture:** REST API Backend (`admin.eazyproperty.co.id/api/v1/`) with CodeIgniter Web Client (BFF)

---

## 1. Architectural Overview & Integration Patterns

### 1.1 System Architecture

Eazy Hospitality operates on a decoupled client-server architecture:
- **Frontend / Client Layer (This Codebase):** A CodeIgniter 3 MVC web application serving dynamic Bootstrap 5 views, managing user session state, and acting as a Backend-For-Frontend (BFF).
- **Core Backend Services:** A centralized RESTful API hosted at `https://admin.eazyproperty.co.id/api/v1/` managing databases, business logic, pricing computations, transaction states, and user records.
- **Third-Party Providers:** Google Maps & Places API for location autocomplete, and Midtrans/MHI Payment Gateway for hosted payment processing.

```mermaid
flowchart TD
    User([End User / Browser])
    CI[CodeIgniter Web App / BFF]
    ApiClient[ApiClient Library<br/>application/libraries/ApiClient.php]
    Backend[(Core API Backend<br/>admin.eazyproperty.co.id)]
    GMaps[Google Maps & Places API]
    PaymentGateway[Payment Gateway / Midtrans]

    User <-->|HTTP / HTML / AJAX| CI
    CI <-->|Internal cURL Client| ApiClient
    ApiClient <-->|REST: GET / POST / PUT / PATCH<br/>Bearer Token Auth| Backend
    User <-->|JS Autocomplete & SDK| GMaps
    User <-->|Hosted Payment Page Redirection| PaymentGateway
    PaymentGateway -.->|Webhook Notifications| Backend
```

### 1.2 Authentication & Security Model

All authenticated requests to the backend API use **Bearer Token Authentication** in the HTTP request headers:

```http
Authorization: Bearer <session_token>
```

- When a user logs in via `Login.php`, the backend returns a JWT/session token.
- The token is saved in the PHP session via `$this->session->set_userdata('token', $token)`.
- `ApiClient.php` automatically inspects `$this->CI->session->userdata('token')` on every outgoing request and injects the `Authorization` header if present.
- Logging out (`Login::logout()`) calls `$this->session->sess_destroy()`, invalidating the client-side authentication context.

### 1.3 Caching Mechanism in `ApiClient.php`

The client utilizes a two-tier caching strategy for GET requests:
1. **Tier 1 — In-Memory Request Cache (`self::$request_cache`):** Prevents duplicate cURL calls to the exact same endpoint with identical parameters within the same PHP script execution lifecycle (0 ms overhead).
2. **Tier 2 — Session Cache (`$cache_seconds > 0`):** Caches API responses across requests within the user's PHP session storage for a configured TTL.
   - Example: `booking/get_project` is cached for **300 seconds** (5 minutes).
   - Example: `booking_car/get_car` is cached for **60 seconds** (1 minute).
   - Any mutating request (`POST`, `PUT`, `PATCH`) automatically purges the in-memory cache via `ApiClient::clear_request_cache()`.

---

## 2. Consumed Backend REST APIs (`admin.eazyproperty.co.id`)

All core endpoints are prefixed by the base URL defined in `.env`:
`API_URL="https://admin.eazyproperty.co.id/api/v1/"`

---

### 2.1 Authentication & Profile APIs

#### `PATCH users/login`
- **Purpose:** Authenticate member credentials and retrieve a bearer authorization token.
- **Called From:** [`Login::logpros()`](application/controllers/Login.php)
- **HTTP Method:** `PATCH`
- **Authentication Required:** No
- **Request Headers:**
  - `Content-Type: application/x-www-form-urlencoded`
- **Request Body Parameters:**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `email` | string | Yes | Registered user email address |
  | `password` | string | Yes | Plaintext user password |
- **Response Format (`application/json`):**
  ```json
  {
    "status": "1",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "message": "Login successful"
  }
  ```
- **Controller Side Effects:**
  - Stores `token` in session: `$this->session->set_userdata('token', $loginResponse->token)`.
  - Immediately invokes `GET users/profile` to populate session data (`customer_name`, `username`, `ktp`, `email`, `lot`, `tnc`, etc.).
- **What to Concern:**
  - Uses HTTP `PATCH` rather than standard `POST`.
  - Status is returned as string `"1"` or int `1`. Non-matching values cause redirect to `/login` with flashdata error `logpros=1`.
  - Redirect loop prevention: Checks `previous_page` against auth routes before redirecting back.

---

#### `GET users/profile`
- **Purpose:** Fetch detailed profile information, membership quotas, owned property lots, and available free night tickets.
- **Called From:** [`Login.php`](application/controllers/Login.php), [`Home.php`](application/controllers/Home.php), [`Cek.php`](application/controllers/Cek.php), [`Profile.php`](application/controllers/Profile.php), [`Myproperty.php`](application/controllers/Myproperty.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes (`Authorization: Bearer <token>`)
- **Query Parameters:** None
- **Response Format (`application/json`):**
  ```json
  {
    "status": "1",
    "data": {
      "username": "3201234567890001",
      "customer_name": "John Doe",
      "id_ktp": "3201234567890001",
      "email": "johndoe@example.com",
      "phone_number_1": "+628123456789",
      "sex": "Male",
      "date_of_birth": "1990-01-01",
      "place_of_birth": "Jakarta",
      "ktp_address": "Jl. Sudirman No. 1",
      "mail_address": "Jl. Sudirman No. 1",
      "bank_name": "BCA",
      "bank_account_number": "1234567890",
      "bank_account_owner_name": "John Doe",
      "tnc": 1
    },
    "lot": [
      [5, 10],
      [7, 5],
      [4, 2]
    ],
    "lot_entrusted": [
      [5, 2],
      [7, 0],
      [4, 1]
    ],
    "free_lot_total": [
      [5, 10],
      [7, 5],
      [4, 2]
    ],
    "free_lot_used": [
      [5, 3],
      [7, 1],
      [4, 0]
    ],
    "free_lot_remaining": [
      [5, 5],
      [7, 4],
      [4, 1]
    ]
  }
  ```
- **What to Concern:**
  - Notice the structure of `lot`, `lot_entrusted`, `free_lot_used`, and `free_lot_remaining`. These are nested arrays where index `0` represents Lavaya Benoa (Project 5), index `1` represents Tamora Canggu (Project 7), and index `2` represents Royal Tulip Springhill (Project 4).
  - Code relies on positional indices `[0][1]`, `[1][1]`, `[2][1]`. If the backend changes ordering, ticket balances will map to the wrong hotel project!

---

#### `POST users/register`
- **Purpose:** Register a new non-member account.
- **Called From:** [`Register::index()`](application/controllers/Register.php)
- **HTTP Method:** `POST`
- **Authentication Required:** No
- **Request Body Parameters:**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `id_ktp` | string | Yes | Identity card number (KTP / Passport) |
  | `customer_name` | string | Yes | User's full legal name |
  | `email` | string | Yes | User email address |
  | `phone_number_1` | string | Yes | Contact phone number |
  | `password` | string | Yes | Plaintext password (min 8 characters) |
  | `mail_address` | string | No | Defaults to `"-"` |
  | `date_of_birth` | string | No | Defaults to `"-"` |
  | `place_of_birth` | string | No | Defaults to `"-"` |
  | `ktp_address` | string | No | Defaults to `"-"` |
- **Response Format:**
  ```json
  {
    "status": "1",
    "message": "Registration successful. Please verify OTP."
  }
  ```
- **What to Concern:**
  - Does not log the user in automatically. Saves `$datapost['id_ktp']` into session key `'request'` and transitions user to OTP activation screen (`register_success.php`).

---

#### `PUT users/register` (Account OTP Activation)
- **Purpose:** Validate 4-digit OTP to activate a newly registered account.
- **Called From:** [`Register::aktifasi()`](application/controllers/Register.php)
- **HTTP Method:** `PUT`
- **Authentication Required:** No
- **Request Body Parameters:**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `otp` | string | Yes | The 4-digit verification code |
  | `request` | string | Yes | The user's `id_ktp` stored in session |
- **Response Format:**
  ```json
  {
    "status": "1",
    "message": "Account activated successfully."
  }
  ```
- **What to Concern:**
  - Uses HTTP `PUT` on endpoint `users/register`.
  - Depends on `$this->session->userdata('request')`. If the user's session expires while waiting for the email, activation will fail.

---

#### `PUT users/forgot_password/request`
- **Purpose:** Request a password reset OTP code sent to user email.
- **Called From:** [`ForgotPassword::index()`](application/controllers/ForgotPassword.php)
- **HTTP Method:** `PUT`
- **Authentication Required:** No
- **Request Body Parameters:**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `request` | string | Yes | User email address |
- **Response Format:**
  ```json
  {
    "status": "1",
    "message": "OTP sent, check your email"
  }
  ```
- **What to Concern:**
  - Controller asserts `$result->message === 'OTP sent, check your email'`. Any minor phrasing deviation from the backend will trigger a client-side error.

---

#### `PUT users/forgot_password`
- **Purpose:** Reset password using the verified OTP code.
- **Called From:** [`ForgotPassword::otp()`](application/controllers/ForgotPassword.php)
- **HTTP Method:** `PUT`
- **Authentication Required:** No
- **Request Body Parameters:**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `otp` | string | Yes | 4-digit OTP string concatenated from `otp1..otp4` |
  | `request` | string | Yes | User email from session `requestedEmail` |
  | `password` | string | Yes | New password |
- **Response Format:**
  ```json
  {
    "status": "1",
    "message": "Password reset successful"
  }
  ```
- **What to Concern:**
  - Hardcoded response checks for `"Invalid OTP."` or `"OTP not valid"`.

---

#### `PUT users/edit`
- **Purpose:** Update profile details, gender, bank account information, or terms & condition agreement.
- **Called From:** [`Home::index()`](application/controllers/Home.php), [`Profile::index()`](application/controllers/Profile.php)
- **HTTP Method:** `PUT`
- **Authentication Required:** Yes (`Bearer <token>`)
- **Request Body Parameters (Dynamic subset):**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `tnc` | integer/string | No | `1` when accepting Terms and Conditions |
  | `sex` | string | No | `"Male"` or `"Female"` |
  | `bank_name` | string | No | Name of receiving bank |
  | `bank_account_number` | string | No | Bank account number |
  | `bank_account_owner_name` | string | No | Name of account holder |
- **Response Format:**
  ```json
  {
    "status": "1",
    "message": "Profile updated successfully"
  }
  ```

---

#### `POST ../auth/change_password`
- **Purpose:** Update user password directly from account settings.
- **Called From:** [`Profile::index()`](application/controllers/Profile.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes (`Bearer <token>`)
- **Request Body Parameters:**
  | Field | Type | Required | Description |
  |---|---|---|---|
  | `password` | string | Yes | New plaintext password |
- **Response Format:**
  ```json
  {
    "status": "1",
    "message": "success"
  }
  ```
- **What to Concern:**
  - Endpoint path is prefixed with `../` relative to `api/v1/`, effectively calling `https://admin.eazyproperty.co.id/api/auth/change_password`.
  - No verification of the user's previous password is required.

---

### 2.2 Hotel & Room Booking APIs

#### `GET booking/get_project`
- **Purpose:** Fetch the list of hotel and resort projects.
- **Called From:** [`Home.php`](application/controllers/Home.php), [`Cek.php`](application/controllers/Cek.php), [`Article.php`](application/controllers/Article.php), [`Myproperty.php`](application/controllers/Myproperty.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Optional / Public
- **Query Parameters:** None
- **Cache TTL:** **300 seconds** (5 minutes) in session.
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "id": "5",
        "name": "Anagata Tanjung Benoa Bali",
        "coverImage": "https://admin.eazyproperty.co.id/images/project/Property5.jpg",
        "icon_web": ["https://admin.eazyproperty.co.id/images/project/icon5.png"],
        "cover_property_web": ["https://admin.eazyproperty.co.id/images/project/Cover5.jpg"],
        "address": "Jalan Telaga Waja No.5, Tanjung Benoa, Kuta Selatan"
      },
      {
        "id": "4",
        "name": "Royal Tulip Springhill Jimbaran Bali",
        "coverImage": "https://admin.eazyproperty.co.id/images/project/Property4.jpg",
        "icon_web": ["https://admin.eazyproperty.co.id/images/project/icon4.png"],
        "cover_property_web": ["https://admin.eazyproperty.co.id/images/project/Cover4.jpg"],
        "address": "Jl. Jimbaran, Bali"
      },
      {
        "id": "7",
        "name": "Anagata Canggu Bali",
        "coverImage": "https://admin.eazyproperty.co.id/images/project/Property7.jpg",
        "icon_web": ["https://admin.eazyproperty.co.id/images/project/icon7.png"],
        "cover_property_web": ["https://admin.eazyproperty.co.id/images/project/Cover7.jpg"],
        "address": "Jalan Pantai Berawa No.99, Tibubeneng, Kuta Utara"
      }
    ]
  }
  ```

---

#### `GET booking/get_room/{prdproj}`
- **Purpose:** Search available room inventory for a specific property and date range.
- **Called From:** [`Cek::room()`](application/controllers/Cek.php), [`Cek::checkout()`](application/controllers/Cek.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes (Unauthenticated users are served `unauthorized.php`).
- **Path Parameter:**
  - `prdproj`: Project ID (e.g. `4`, `5`, or `7`)
- **Query Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `start_date` | string (YYYY-MM-DD) | Yes | Stay check-in date |
  | `end_date` | string (YYYY-MM-DD) | Yes | Stay check-out date |
  | `guest` | integer | Yes | Total guest count (`adult + children`) |
  | `room_count` | integer | Yes | Number of rooms requested |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "id": "12",
        "name": "Anagata Tanjung Benoa Bali",
        "room_type": "Deluxe Suite",
        "price": 850000,
        "photo": [
          "https://admin.eazyproperty.co.id/images/rooms/12/photo_1.jpg"
        ],
        "info": "Spacious suite overlooking the garden",
        "bedroom": "1 King Bed",
        "bathroom": "En-suite bathroom with shower and bathtub",
        "mainbedroom": "Master bedroom with ocean view",
        "multifunctionroom": "Living area with sofa bed"
      }
    ]
  }
  ```

---

#### `GET setting/additional`
- **Purpose:** Retrieve property-specific and room-specific optional add-ons and extra beds.
- **Called From:** [`Cek::checkout()`](application/controllers/Cek.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Query Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id_room` | integer | Yes | Target room ID |
  | `start_date` | string (YYYY-MM-DD) | Yes | Check-in date |
  | `end_date` | string (YYYY-MM-DD) | Yes | Check-out date |
  | `room_count` | integer | Yes | Number of rooms |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "name": "breakfast",
        "display": "Breakfast Buffet",
        "description": "Daily buffet breakfast",
        "price": 125000,
        "icon": "BREAKFAST"
      },
      {
        "name": "extra_bed",
        "display": "Extra Bed Double",
        "description": "Additional rollaway bed",
        "price": 250000,
        "icon": "EXTRA_BED_DOUBLE"
      }
    ]
  }
  ```

---

#### `GET booking/display_price`
- **Purpose:** Compute the authoritative itemized price breakdown for room bookings.
- **Called From:** [`Cek::checkout()`](application/controllers/Cek.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Query Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id_room` | integer | Yes | Selected room ID |
  | `start_date` | string (YYYY-MM-DD) | Yes | Check-in date |
  | `end_date` | string (YYYY-MM-DD) | Yes | Check-out date |
  | `room_count` | integer | Yes | Number of rooms |
  | `free_night` | integer | No | Count of membership free nights to apply |
  | `breakfast` | integer | No | Quantity of breakfasts requested |
  | `extra_bed` | integer | No | Quantity of double extra beds |
  | `extra_single_bed` | integer | No | Quantity of single extra beds |
  | `upgrade_to_family_suite` | integer | No | Upgrade flag/count |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": {
      "price": 1700000,
      "high_season_price": 200000,
      "deposit_charge": 500000,
      "upgrade_charge": 0,
      "amenities_charge": 50000,
      "service_charge": 25000,
      "additional_charge": [
        {
          "display": "Breakfast Buffet",
          "price": 250000
        }
      ],
      "total": 2725000
    }
  }
  ```
- **What to Concern:**
  - All pricing MUST be treated as read-only. The frontend does not calculate taxes or discounts.
  - Applying `free_night` reduces the room charge. The backend validates whether the customer has remaining free night quota.

---

#### `POST booking/create`
- **Purpose:** Create and reserve a hotel room booking.
- **Called From:** [`Payment::index()`](application/controllers/Payment.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id_room` | integer | Yes | Target room ID |
  | `customer_name` | string | Yes | Booker/Member full name |
  | `id_ktp` | string | Yes | Booker ID card number |
  | `customer_name_guest` | string | Yes | Staying guest full name |
  | `email_guest` | string | Yes | Guest email |
  | `phone_guest` | string | Yes | Guest telephone number |
  | `id_ktp_guest` | string | Yes | Guest identity number |
  | `json` | string (JSON) | Yes | Serialized special requests (see structure below) |
  | `number_day` | integer | Yes | Total nights of stay |
  | `date_start` | string (YYYY-MM-DD) | Yes | Check-in date |
  | `date_end` | string (YYYY-MM-DD) | Yes | Check-out date |
  | `adult` | integer | Yes | Adult count |
  | `child` | integer | Yes | Child count |
  | `room_count` | integer | Yes | Room count |
  | `extra_single_bed` | integer | No | Extra single bed count |
  | `extra_bed` | integer | No | Extra double bed count |
  | `free_night` | integer | No | Free night voucher count used |
  | `upgrade_to_family_suite` | integer | No | Upgrade flag |
  | `breakfast` | integer | No | Breakfast count |
- **Special Request `json` Format:**
  ```json
  {
    "check_in": "14:00",
    "check_out": "12:00",
    "crib": "1",
    "birthday": "",
    "arrive": "13:00",
    "honeymoon": "",
    "closeLift": "1",
    "doubleBed": "1",
    "twinBed": ""
  }
  ```
- **Response Format:**
  ```json
  {
    "status": "1",
    "id": 10482,
    "message": "Booking created successfully"
  }
  ```

---

#### `POST payment/pay/mhi`
- **Purpose:** Generate payment gateway URL for a room booking.
- **Called From:** [`Payment::index()`](application/controllers/Payment.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id` | integer | Yes | Booking ID returned from `booking/create` |
  | `method` | string | Yes | Payment method identifier (e.g. `bri`, `bni`, `mandiri`, `permata`, `bsi`, `cimb`, `bjb`, `sampoerna`, `bnc`, `qris`, `cc`) |
- **Response Format:**
  ```json
  {
    "status": "1",
    "payment_page_url": "https://app.midtrans.com/snap/v2/vtweb/..."
  }
  ```
- **Controller Side Effects:**
  - Clears booking session data: `unset_userdata(['datapost', 'datapost2', 'payment_data'])`.
  - Redirects browser directly to `payment_page_url`.

---

#### `GET booking/list`
- **Purpose:** Fetch historical and active room bookings for the authenticated user.
- **Called From:** [`Mybooking::index()`](application/controllers/Mybooking.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Query Parameters:** None
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "id": "10482",
        "name": "Anagata Tanjung Benoa Bali",
        "room_type": "Deluxe Suite",
        "room_photo": ["https://admin.eazyproperty.co.id/images/rooms/12/photo_1.jpg"],
        "date_start": "2026-11-01",
        "date_end": "2026-11-03",
        "customer_name": "John Doe",
        "purchased_on": "2026-10-24 15:30:00",
        "price": 2725000,
        "active": "Settled"
      }
    ]
  }
  ```
- **Transaction Status Mapping (`active`):**
  - `"Open"` → Displayed as `Pending` (#5BB73A)
  - `"Settled"` → Displayed as `Paid` (#5BB73A)
  - `"Cancelled"` → Displayed as `Cancelled` (#FF0000)
  - `"Expired"` → Displayed as `Expired` (#000000)

---

#### `GET booking/{id}/detail`
- **Purpose:** Get complete voucher and receipt links for a confirmed room booking.
- **Called From:** [`Mybooking::booking_details()`](application/controllers/Mybooking.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Path Parameter:**
  - `id`: Booking ID
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": {
      "id": "10482",
      "project_name": "Anagata Tanjung Benoa Bali",
      "project_photo": [
        "https://admin.eazyproperty.co.id/images/project/Property5.jpg",
        "https://admin.eazyproperty.co.id/images/project/Property5_detail.jpg"
      ],
      "id_member": "MEM-2024-001",
      "customer_name": "John Doe",
      "purchased_on": "2026-10-24 15:30:00",
      "room_type": "Deluxe Suite",
      "date_start": "2026-11-01",
      "date_end": "2026-11-03",
      "payment_page_url": "https://app.midtrans.com/snap/...",
      "receipt": "https://admin.eazyproperty.co.id/receipt/10482.pdf",
      "confirmation": "https://admin.eazyproperty.co.id/confirmation/10482.pdf"
    }
  }
  ```

---

### 2.3 Car Rental & Airport Transfer APIs

Rental modes are standardized across the car module:
- `mode=1`: Multi-day rental with driver (`driver=1`)
- `mode=2`: Multi-day self-drive rental without driver (`driver=0`)
- `mode=3`: One-way airport transfer with driver (`driver=1`)

---

#### `GET booking_car/get_car`
- **Purpose:** Search available vehicles based on rental mode, dates, and locations.
- **Called From:** [`Car_rental::search()`](application/controllers/Car_rental.php), [`Car_rental::display_price()`](application/controllers/Car_rental.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes (`Authorization: Bearer <token>`; unauthenticated requests return `HTTP 401`, and `Car_rental` renders `unauthorized.php` while preserving `previous_page`)
- **Cache TTL:** **60 seconds** in session (non-empty successful responses only).
- **Query Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `mode` | integer (1, 2, 3) | Yes | Rental mode (1: With Driver, 2: Self-drive, 3: Airport Transfer) |
  | `date_start` | string (YYYY-MM-DD) | Yes | Rental start date |
  | `date_end` | string (YYYY-MM-DD) | Yes | Rental end date (Mode 2 uses exclusive end date `date_start + days` so `night >= 1`; Mode 3 forced equal to `date_start`) |
  | `pickup_lat` | float/string | No | Pickup coordinate latitude |
  | `pickup_long` | float/string | No | Pickup coordinate longitude |
  | `pickup_name` | string | No | Pickup location name |
  | `pickup_detail` | string | Yes | Detailed address or landmark (falls back to `pickup_name` or `"-"` when empty) |
  | `from` | string | Mode 3 | Airport origin / pickup point |
  | `to` | string | Mode 3 | Drop-off destination point |
- **Response Structure:**
  ```json
  {
    "status": true,
    "data": [
      {
        "id": 1,
        "active": 1,
        "car_name": "Mitsubishi Xpander Exceed",
        "car_type": "MPV",
        "seat_capacity": 5,
        "transmission": "Automatic",
        "stock": 6,
        "stock_remaining": 6,
        "car_cc": "1500",
        "fuel": "Petrol",
        "year": 2024,
        "baggage_capacity": "3 large suitcase",
        "price": 320000,
        "base_price": 400000,
        "transaction_price": 400000,
        "discount": 80000,
        "photo": [
          "https://admin.eazyproperty.co.id/images/car/1/Xpander_6.jpg"
        ]
      }
    ]
  }
  ```

- **Driver Unavailability Handling:** If the backend returns `HTTP 502` (or status `502`) with `'Driver not available.'`, `Car_rental::search()` sets `driver_unavailable` and renders the **Driver Availability** WhatsApp + QR modal (`partials/driver_availability_modal.php`) directly on `search_car.php` instead of displaying a generic error. `Car_rental::display_price()` flashes `driver_unavailable` and redirects back to `/car_rental/search` to display the same modal.

---

#### `GET booking_car/display_price`
- **Purpose:** Retrieve authoritative price calculations for a selected vehicle.
- **Called From:** [`Car_rental::display_price()`](application/controllers/Car_rental.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes (`Authorization: Bearer <token>`)
- **Query Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `mode` | integer (1, 2, 3) | Yes | Rental mode |
  | `date_start` | string (YYYY-MM-DD) | Yes | Start date |
  | `date_end` | string (YYYY-MM-DD) | Yes | End date (Mode 2 requires `date_end > date_start`) |
  | `id_car` | integer | Yes | Selected car ID |
  | `driver` | integer (0 or 1) | Yes | 1 for driver included, 0 for self-drive |
  | `from` / `to` | string | Mode 3 | Origin and destination |
- **Response Structure:**
  ```json
  {
    "status": true,
    "data": {
      "id": 1,
      "driver_price": 0,
      "transaction_price": 400000,
      "price": 320000,
      "base_price": 400000,
      "discount": 80000,
      "night": 1,
      "service_charge": 10000,
      "total": 330000
    }
  }
  ```

- **Driver Unavailability Handling:** If the backend returns `HTTP 502` (or status `502`) with `'Driver not available.'`, `Car_rental::display_price()` flashes `driver_unavailable` and redirects back to `/car_rental/search` to display the **Driver Availability** WhatsApp + QR modal.

---

#### `POST booking_car/create`
- **Purpose:** Submit a car rental or airport transfer reservation.
- **Called From:** [`Car_payment::index()`](application/controllers/Car_payment.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `mode` | integer | Yes | 1, 2, or 3 |
  | `date_start` | string (YYYY-MM-DD) | Yes | Start date |
  | `date_end` | string (YYYY-MM-DD) | Yes | End date |
  | `id_car` | integer | Yes | Vehicle ID |
  | `driver` | integer (0 or 1) | Yes | Driver flag |
  | `id_ktp_guest` | string | Yes | Guest ID card / passport |
  | `customer_name_guest` | string | Yes | Guest full name |
  | `email_guest` | string | Yes | Contact email |
  | `phone_guest` | string | Yes | Contact mobile number |
  | `time` | string (HH:mm) | Yes | Scheduled pickup time (e.g. `"10:00"`) |
  | `pickup_lat` | float/string | Yes | Pickup latitude |
  | `pickup_long` | float/string | Yes | Pickup longitude |
  | `pickup_name` | string | Yes | Pickup venue name |
  | `pickup_detail` | string | Yes | Notes / flight arrival details |
  | `dropoff_lat` | float/string | Yes | Dropoff latitude |
  | `dropoff_long` | float/string | Yes | Dropoff longitude |
  | `dropoff_name` | string | Yes | Dropoff venue name |
  | `dropoff_detail` | string | Yes | Dropoff specific notes |
  | `flight_details` | string | No | Mode 3 flight number (e.g. `"GA-402"`) |
  | `bookfor` | integer (1 or 2) | Yes | 1: Self, 2: Other person |
  | `notes` | string | No | Special requests |
  | `free_night` | integer | Yes | Fixed at `0` |
  | `from` | string | Mode 3 | Origin venue |
  | `to` | string | Mode 3 | Destination venue |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "id": 5012,
    "driver": 1,
    "message": "Car booking created"
  }
  ```
- **Driver Unavailability Handling:** If the backend returns `HTTP 502` (or status `502`) with `'Driver not available.'` (detected via `MY_Controller::is_driver_unavailable_response()`, without relying on a `driver: 0` property), `Car_payment::index()` skips `booking_car/pay`, preserves session state, sets `driver_unavailable` flashdata, and redirects back to `/car_rental/car_payment_methods` to display the **Driver Availability** WhatsApp + QR modal (or returns JSON `{ driver_unavailable: true }` for AJAX requests).

---

#### `POST booking_car/pay`
- **Purpose:** Generate payment gateway URL for a car rental booking.
- **Called From:** [`Car_payment::index()`](application/controllers/Car_payment.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id` | integer | Yes | Car booking ID from `booking_car/create` |
  | `method` | string | Yes | Payment method identifier (`bri`, `bni`, `qris`, etc.) |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "payment_page_url": "https://app.midtrans.com/snap/v2/vtweb/..."
  }
  ```
- **Controller Side Effects:**
  - Clears all car rental session keys: `unset_userdata(['car_search_params', 'car_selected', 'car_booking_details', 'car_payment_data'])`.

---

#### `GET booking_car/list`
- **Purpose:** Fetch historical car rentals and airport transfers for the logged-in customer.
- **Called From:** [`Mybooking::index()`](application/controllers/Mybooking.php), [`Car_rental::booking_details()`](application/controllers/Car_rental.php), [`Car_rental::pending_payment_methods()`](application/controllers/Car_rental.php), [`Car_payment::change_method()`](application/controllers/Car_payment.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Query Parameters:** None
- **Response Structure:**
  ```json
  {
    "status": true,
    "data": [
      {
        "id": 6,
        "id_car": 2,
        "id_driver": 1,
        "id_booking": 3,
        "driver_name": "Ahmad",
        "customer_name": "Customer Test2",
        "customer_name_guest": "Customer Test2",
        "email_guest": "yohanna1977@gmail.com",
        "phone_guest": "6287878730127",
        "number_day": 1,
        "date_start": "2026-12-23",
        "date_end": "2026-12-23",
        "time": "10:00",
        "pickup_name": "I Gusti Ngurah Rai International Airport",
        "pickup_detail": "Eazy Carwash | Flight: GA-402",
        "dropoff_name": "Eazy Carwash",
        "dropoff_detail": "-",
        "notes": "[Flight: GA-402]",
        "base_price": 150000,
        "price": 130000,
        "transaction_price": 150000,
        "active": 1,
        "transaction_status": "PENDING",
        "merchant_ref_no": "C1-23122600006",
        "payment_page_url": "https://checkout.xendit.co/web/...",
        "photo": [
          "https://admin.eazyproperty.co.id/images/car/2/Brio_6.jpg"
        ],
        "purchased_on": "1797853131746"
      }
    ]
  }
  ```
- **Schema Notes:**
  - `id` is the car booking record ID (`merchant_ref_no` embeds this ID).
  - `id_booking` carries the rental mode (`1` = With Driver, `2` = Without Driver, `3` = Airport Transfer); `mode` is not returned directly by this endpoint.
  - `id_driver` is `0` (and `driver_name` is `"-"`) for Mode 2 self-drive bookings, and a positive driver ID for Mode 1 and Mode 3 bookings.
  - `number_day` is the authoritative rental duration in days.
  - `car_name` and vehicle specs are omitted by `booking_car/list` (only `id_car` and `photo` are returned); `MY_Controller::enrich_car_bookings()` enriches missing car metadata from the cached `booking_car/get_car` catalog.
  - `GET booking_car/{id}/detail` is not implemented on the backend (`HTTP 404`); detail pages resolve the booking from `booking_car/list`.

---

#### `GET /download/confirmation/car/{id}` & `GET /download/receipt/car/{id}`
- **Purpose:** Download the PDF booking confirmation voucher or payment receipt for a paid car rental booking.
- **Host Path:** Root-relative on `https://admin.eazyproperty.co.id` (outside `/api/v1/`).
- **Called From:** [`Car_rental::download_confirmation()`](application/controllers/Car_rental.php), [`Car_rental::download_receipt()`](application/controllers/Car_rental.php) (server-side authenticated proxy via `ApiClient::download_file()`).
- **HTTP Method:** `GET`
- **Authentication Required:** Yes (`Authorization: Bearer <token>`, with automatic `?token=` fallback server-side)
- **Response:** `application/pdf` binary stream.

---

### 2.4 Membership Installments & Property Assets

#### `GET installment/detail`
- **Purpose:** Fetch membership accounts and installment balances for the user profile.
- **Called From:** [`Profile::index()`](application/controllers/Profile.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Query Parameters:** None
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "nomor_anggota": "EZ-0129",
        "nomor_anggota_elite": "-",
        "nomor_anggota_elite_plus": "-",
        "status": 0,
        "sisa_pembayaran_angsuran": "Rp 12.000.000"
      }
    ]
  }
  ```

---

#### `POST installment/history`
- **Purpose:** Get full payment schedule and download receipts for a specific member ID.
- **Called From:** [`Profile::get_installment_history()`](application/controllers/Profile.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id_member` | string | Yes | Member ID string (e.g. `"EZ-0129"`) |
  | `all` | integer | Yes | `1` to fetch complete historical rows |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "angsuran_ke": 1,
        "tanggal_jatuh_tempo": "2026-01-10",
        "tanggal_pembayaran": "2026-01-08",
        "jumlah_pembayaran": "Rp 2.000.000",
        "keterangan": "Installment 1 of 12",
        "jumlah_keanggotaan": "1",
        "e_kwitansi": "https://admin.eazyproperty.co.id/receipt/kwitansi_1.pdf"
      },
      {
        "angsuran_ke": 2,
        "tanggal_jatuh_tempo": "2026-02-10",
        "tanggal_pembayaran": "-",
        "jumlah_pembayaran": "Rp 2.000.000",
        "keterangan": "Installment 2 of 12",
        "jumlah_keanggotaan": "1",
        "e_kwitansi": null
      }
    ]
  }
  ```

---

#### `POST installment/pay`
- **Purpose:** Generate a payment gateway URL for paying an installment.
- **Called From:** [`Profile::installment_pay()`](application/controllers/Profile.php)
- **HTTP Method:** `POST`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id_member` | string | Yes | Member ID code |
  | `amount` | integer | Yes | Numeric amount in Rupiah |
  | `method` | string | Yes | Payment method identifier |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "payment_page_url": "https://app.midtrans.com/snap/v2/vtweb/..."
  }
  ```

---

#### `GET customer/property`
- **Purpose:** List property investments and certificates owned by the authenticated user.
- **Called From:** [`Myproperty::index()`](application/controllers/Myproperty.php)
- **HTTP Method:** `GET`
- **Authentication Required:** Yes
- **Query Parameters:** None
- **Response Structure:**
  ```json
  {
    "status": "1",
    "data": [
      {
        "id": "1",
        "project_name": "Anagata Tanjung Benoa Bali",
        "lot": "Unit 204",
        "status": "Active"
      }
    ]
  }
  ```

---

#### `PUT lot/entrusted`
- **Purpose:** Entrust property stay tickets to the company for monetization.
- **Called From:** [`Myproperty::index()`](application/controllers/Myproperty.php)
- **HTTP Method:** `PUT`
- **Authentication Required:** Yes
- **Request Body Parameters:**
  | Parameter | Type | Required | Description |
  |---|---|---|---|
  | `id_project` | integer | Yes | Project ID (`4`, `5`, or `7`) |
  | `num` | integer | Yes | Number of tickets to entrust |
- **Response Structure:**
  ```json
  {
    "status": "1",
    "message": "success"
  }
  ```

---

## 3. Internal Application Endpoints (CodeIgniter Controllers)

The following table documents all web endpoints exposed by the CodeIgniter frontend:

| URI Route | Controller Method | Allowed HTTP | Auth Required | Purpose & Function |
|---|---|---|---|---|
| `/` or `/home` | [`Home::index`](application/controllers/Home.php) | `GET`, `POST` | No | Renders home landing page; updates TNC if POSTed (`tncVal`). |
| `/login` | [`Login::index`](application/controllers/Login.php) | `GET` | No | Renders login page and records HTTP referer. |
| `/login/logpros` | [`Login::logpros`](application/controllers/Login.php) | `POST` | No | Authenticates member via API and initializes session. |
| `/login/logout` | [`Login::logout`](application/controllers/Login.php) | `GET` | No | Destroys PHP session and redirects to home. |
| `/register` | [`Register::index`](application/controllers/Register.php) | `GET`, `POST` | No | Renders register form; creates account via API on submit. |
| `/register/aktifasi` | [`Register::aktifasi`](application/controllers/Register.php) | `GET`, `POST` | No | Validates 4-digit OTP code to activate account. |
| `/forgotpassword` | [`ForgotPassword::index`](application/controllers/ForgotPassword.php) | `GET`, `POST` | No | Requests OTP for password reset. |
| `/forgotpassword/otp` | [`ForgotPassword::otp`](application/controllers/ForgotPassword.php) | `GET`, `POST` | No | Verifies OTP and resets password. |
| `/car_rental` | [`Car_rental::index`](application/controllers/Car_rental.php) | `GET` | No | Renders car rental search form. |
| `/car_rental/search` | [`Car_rental::search`](application/controllers/Car_rental.php) | `GET` | No | Executes car search API with mode parameters. |
| `/car_rental/display_price/{id}` | [`Car_rental::display_price`](application/controllers/Car_rental.php) | `GET` | No | Computes car price and shows details/zone sidebar. |
| `/car_rental/booking_step1` | [`Car_rental::booking_step1`](application/controllers/Car_rental.php) | `GET`, `POST` | Yes | Booking Step 1: Collects guest info and pickup details. |
| `/car_rental/booking_step2` | [`Car_rental::booking_step2`](application/controllers/Car_rental.php) | `GET` | Yes | Booking Step 2: Read-only review order before payment. |
| `/car_rental/car_payment_methods` | [`Car_rental::car_payment_methods`](application/controllers/Car_rental.php) | `GET` | Yes | Booking Step 3: Select bank/gateway for car rental. |
| `/car_rental/booking_details/{id}/{status}` | [`Car_rental::booking_details`](application/controllers/Car_rental.php) | `GET` | Yes | Displays car rental voucher, itinerary, guest info, and receipt/payment actions from My Booking. |
| `/car_rental/download_confirmation/{id}` | [`Car_rental::download_confirmation`](application/controllers/Car_rental.php) | `GET` | Yes | Streams the paid car booking confirmation PDF from `/download/confirmation/car/{id}`. |
| `/car_rental/download_receipt/{id}` | [`Car_rental::download_receipt`](application/controllers/Car_rental.php) | `GET` | Yes | Streams the paid car booking receipt PDF from `/download/receipt/car/{id}`. |
| `/car_rental/pending_payment_methods/{id}` | [`Car_rental::pending_payment_methods`](application/controllers/Car_rental.php) | `GET` | Yes | Select a new payment method for an existing pending car rental booking from My Booking. |
| `/car_payment` | [`Car_payment::index`](application/controllers/Car_payment.php) | `GET` | Yes | Submits `booking_car/create` & redirects to payment URL. |
| `/car_payment/change_method` | [`Car_payment::change_method`](application/controllers/Car_payment.php) | `POST` | Yes | Verifies pending car booking and re-calls `booking_car/pay` with the new method, redirecting to the new payment URL. |
| `/cek/index/{project_id}` | [`Cek::index`](application/controllers/Cek.php) | `GET`, `POST` | No | Hotel landing page with interactive image carousel & dates. |
| `/cek/room` | [`Cek::room`](application/controllers/Cek.php) | `POST` | Yes (Gate) | Renders list of available rooms for selected project. |
| `/cek/checkout/{room_id}` | [`Cek::checkout`](application/controllers/Cek.php) | `GET`, `POST` | Yes | Step 1 (form) & Step 2 (review order) for hotel booking. |
| `/payment_methods` | [`Payment_methods::index`](application/controllers/Payment_methods.php) | `GET` | Yes | Step 3: Choose bank/payment method for room booking. |
| `/payment_methods/pending/{id}` | [`Payment_methods::pending`](application/controllers/Payment_methods.php) | `GET` | Yes | Select a new payment method for an existing pending room booking from My Booking. |
| `/payment` | [`Payment::index`](application/controllers/Payment.php) | `GET` | Yes | Submits `booking/create` and redirects to Midtrans. |
| `/payment/change_method` | [`Payment::change_method`](application/controllers/Payment.php) | `POST` | Yes | Verifies pending room booking and re-calls `payment/pay/mhi` with the new method, redirecting to the new payment URL. |
| `/mybooking` | [`Mybooking::index`](application/controllers/Mybooking.php) | `GET` | Yes | Lists room and car rental booking history with retry handling. |
| `/mybooking/booking_details/{id}/{status}` | [`Mybooking::booking_details`](application/controllers/Mybooking.php) | `GET` | Yes | Shows room voucher, check-in details, and PDF receipt. |
| `/profile` | [`Profile::index`](application/controllers/Profile.php) | `GET`, `POST` | Yes | Manages profile, changes password, updates bank details. |
| `/profile/get_installment_history` | [`Profile::get_installment_history`](application/controllers/Profile.php) | `POST` | Yes | **AJAX JSON endpoint**: Returns installment table schedule. |
| `/profile/set_payment_session` | [`Profile::set_payment_session`](application/controllers/Profile.php) | `POST` | Yes | Prepares session for paying an installment. |
| `/payment_methods_installment` | [`Payment_methods_installment::index`](application/controllers/Payment_methods_installment.php) | `GET` | Yes | Select payment method for installment payment. |
| `/profile/installment_pay` | [`Profile::installment_pay`](application/controllers/Profile.php) | `GET` | Yes | Calls `installment/pay` and redirects to payment URL. |
| `/myproperty` | [`Myproperty::index`](application/controllers/Myproperty.php) | `GET`, `POST` | Yes | View property lots and submit ticket entrustment requests. |
| `/article` | [`Article::index`](application/controllers/Article.php) | `GET` | No | Renders article / promo page with cached project list. |
| `/faq` | [`Faq::index`](application/controllers/Faq.php) | `GET` | No | Renders FAQ documentation view. |
| `/tac` | [`Tac::index`](application/controllers/Tac.php) | `GET` | No | Terms and conditions static page. |
| `/privacypolicy` | [`Privacypolicy::index`](application/controllers/Privacypolicy.php) | `GET` | No | Privacy policy static page. |

---

## 4. Third-Party Integrations & External Endpoints

### 4.1 Google Maps & Places JavaScript API
- **Endpoint:** `https://maps.googleapis.com/maps/api/js?key={GOOGLE_MAPS_API_KEY}&libraries=places&v=weekly&callback=startInitMap`
- **Config Key:** `.env` → `GOOGLE_MAPS_API_KEY`
- **Usage:**
  - `Cek.php` injects the script tag on hotel detail view to render interactive property coordinates.
  - `Car_rental.php` and `car_booking_step1.php` utilize the Google Places library for auto-completing pickup and drop-off coordinates (`pickup_lat`, `pickup_long`).
- **Safety Fallback:**
  - `car_booking_step1.php` includes an `$experimental_lock_locations` toggle:
    ```php
    $locked_locations_list = [
      ['name' => 'I Gusti Ngurah Rai International Airport', 'lat' => '-8.748169', 'lng' => '115.167172'],
      ['name' => 'Anagata Tanjung Benoa Bali', 'lat' => '-8.761895', 'lng' => '115.221664'],
      ['name' => 'Eazy Carwash', 'lat' => '-8.670458', 'lng' => '115.170425']
    ];
    ```
    If enabled, it restricts pickups/drop-offs to safe predetermined hubs.

### 4.2 Midtrans / MHI Payment Gateway (Hosted Checkout)
- **Initiation Endpoints (Backend API):**
  - Hotel: `payment/pay/mhi`
  - Car: `booking_car/pay`
  - Installment: `installment/pay`
- **Supported Payment Channels:**
  - **Virtual Accounts:** BRI, BNI, Mandiri, Permata, BSI, CIMB, BJB, Sampoerna, BNC (BCA is disabled in the frontend UI).
  - **E-Wallets:** QRIS (GoPay, OVO, ShopeePay, Dana, LinkAja).
  - **Card Payments:** Credit Card (Visa / MasterCard / JCB).
- **Payment Fee Calculation:**
  - Bank Transfer: Fixed Rp 15.000 fee added in the view.
  - QRIS: 1% dynamic surcharge.
  - Credit Card: 3.9% dynamic surcharge.

---

## 5. Critical Engineering Concerns & Best Practices

### 5.1 Pricing Integrity (Strict Non-Derivation)
> [!IMPORTANT]
> **All final prices MUST originate from the backend.**  
> The client-side views never calculate room rates, high season fees, taxes, or discounts independently. The frontend only displays values returned by `booking/display_price` or `booking_car/display_price`. Altering prices on the frontend will result in backend transaction validation failure or incorrect payment gateway amounts.

### 5.2 Session State & Multi-Tab Desynchronization
- Multi-step booking funnels (Car: Steps 1 → 2 → 3; Hotel: Room → Checkout → Payment Methods) store intermediate payloads in PHP sessions:
  - Car session keys: `car_search_params`, `car_selected`, `car_booking_details`, `car_payment_data`.
  - Room session keys: `datapost`, `datapost2`, `payment_data`.
- **Concern:** If a user opens two tabs simultaneously (e.g. searching a car in tab 1 while booking a room in tab 2), session keys can overwrite each other. Ensure error handling gracefully redirects to search instead of producing PHP fatal errors.

### 5.3 Positional Indexing of Property Lot Arrays
- In `users/profile`, quotas are returned as unkeyed arrays:
  - `lot[0]` = Benoa / Lavaya (Project ID 5)
  - `lot[1]` = Tamora / Canggu (Project ID 7)
  - `lot[2]` = Royal Tulip Springhill (Project ID 4)
- **Concern:** If backend administrators add a new property or reorder projects in the database, this hardcoded 0/1/2 mapping will misattribute owned lots and free nights to the wrong hotels. Future refactoring should request key-value pairs (e.g. `{"5": 10, "7": 5}`).

### 5.4 Relative Endpoint Paths
- `Profile.php` calls `$this->apiclient->post("../auth/change_password", ...)`.
- **Concern:** This works because `ApiClient::post()` concatenates `$this->api_url . $endpoint`, resulting in `https://admin.eazyproperty.co.id/api/v1/../auth/change_password`, which cURL normalizes to `https://admin.eazyproperty.co.id/api/auth/change_password`. If cURL configuration changes or proxying is introduced, path normalization could fail.

### 5.5 SSL Certificate Verification in `ApiClient.php`
- `CURLOPT_SSL_VERIFYPEER => 0` is currently enabled in `application/libraries/ApiClient.php`.
- **Concern:** In production environments, peer verification should be enabled (`CURLOPT_SSL_VERIFYPEER => true`) with valid CA bundle certificates to prevent man-in-the-middle (MITM) attacks between the web server and API backend.

### 5.6 Date Arithmetic & Timezone
- The application processes dates in `Y-m-d` format and computes day differences using PHP's `DateTime::diff`.
- Ensure server time is synchronized to `Asia/Makassar` (WITA, Bali timezone) or `Asia/Jakarta` (WIB) so that midnight cutoffs and high season checks align with Bali hospitality operational hours.
