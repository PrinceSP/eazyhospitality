# Rent Car Feature — Technical Specification & Implementation Guide

> **Last Updated:** 2026-05-17  
> **Status:** Implementation Complete — UI Parity Achieved  
> **Author:** System Architect  

---

## 1. Feature Overview

The Rental Car module enables users to search, view pricing, fill booking details, review, and pay for car rentals through the Eazy Hospitality platform. It supports **three distinct rental modes**:

| Mode | Value | Driver Param | Description |
|------|-------|-------------|-------------|
| With Driver | `mode=1` | `driver=1` | Multi-day rental including a driver |
| Without Driver | `mode=2` | `driver=0` | Self-drive multi-day rental |
| Airport Transport | `mode=3` | `driver=1` | One-way transfer to/from airport with driver |

---

## 2. Current State Assessment

### 2.1 What Exists (Working)
- `Car_rental.php` controller with `index()`, `search()`, `display_price()`, `create()` methods
- `search_car.php` view — search form + car results listing
- `car_detail.php` view — car details + booking form (combines details & booking into one step)
- `ApiClient.php` library — centralized API communication with Bearer token auth
- Integration with `template.php` layout

### 2.2 Critical Gaps (Must Fix)

| # | Gap | Impact |
|---|-----|--------|
| 1 | **Mode is hardcoded to `2`** in `search()`, `display_price()`, and `create()` | Only "with driver" works; airport transfer and without-driver are broken |
| 2 | **No mode selection UI** on the search page | Users cannot choose their rental type |
| 3 | **Missing multi-step booking flow** | Mockups show a 3-step flow (Your Information → Review → Payment); current code has a single form |
| 4 | **No session-based state management** for car booking | Room booking uses `session->set_userdata()` pattern; car rental doesn't |
| 5 | **`create()` skips payment method selection** | Room flow goes Search → Details → Review → Payment Methods → Payment; car goes directly to `booking_car/pay` |
| 6 | **Missing mode-specific UI elements** | Zone selection (modes 1&2), airport location fields (mode 3), service includes/excludes lists |
| 7 | **No Rent Policy / Cancellation Policy display** | Mockups show collapsible policy sections on display_price and step1 pages |
| 8 | **Missing Rental Zone Area sidebar** | Mockups show a zone map + Inside Town / Outside Town info on display_price page |

---

## 3. Architecture & Data Flow

### 3.1 Booking Flow (Target State)

```
[Search Page]         →  [Display Price]      →  [Step 1: Your Info]  →  [Step 2: Review]  →  [Payment Methods]  →  [Payment API]
index() / search()       display_price($id)       booking_step1()         booking_step2()       Payment_methods        Payment
GET get_car              GET display_price         (form entry)            (read-only review)    (select method)        POST create + pay
```

### 3.2 Session State Management Pattern

Following the established room booking pattern from `Cek.php`:

```php
// Step 1: Store search params when user searches
$this->session->set_userdata('car_search_params', $params);

// Step 2: Store selected car + price data when user selects a car
$this->session->set_userdata('car_selected', [
    'car_info' => $car_info,
    'price_data' => $price_data,
    'mode' => $mode,
    'driver' => $driver
]);

// Step 3: Store booking details when user fills the form
$this->session->set_userdata('car_booking_details', $bookingFormData);

// Step 4: Payment_methods reads session to show price breakdown
// Step 5: Payment controller reads session to POST create + pay
```

### 3.3 API Endpoints

| Step | Method | Endpoint | Key Params |
|------|--------|----------|------------|
| Search | GET | `booking_car/get_car` | `mode`, `date_start`, `date_end`, `pickup_lat`, `pickup_long`, `pickup_name`, `pickup_detail` |
| Price | GET | `booking_car/display_price` | `mode`, `date_start`, `date_end`, `id_car`, `driver` |
| Create | POST | `booking_car/create` | `mode`, dates, car id, driver, guest info, pickup/dropoff details, notes |
| Pay | POST | `booking_car/pay` | `id` (booking_id), `method` |

> **⚠️ IMPORTANT: All pricing is calculated on the backend.**  
> The `booking_car/display_price` API returns the complete price breakdown (per-day rate, number of days, taxes, service fees, total). The frontend **must not** calculate or derive any price values — it only renders what the API returns. This applies to all price display sections across display_price, step1, step2, and payment views.

### 3.4 Authentication

All API calls go through `ApiClient.php` which automatically injects `Authorization: Bearer {token}` from `$this->session->userdata('token')`. The car rental controller should check for token presence before allowing booking steps (same as `Cek.php` line 130-137).

---

## 4. Controller Refactoring Spec — `Car_rental.php`

### 4.1 `index()` — No Changes Needed
Loads the search page. Works correctly.

### 4.2 `search()` — Dynamic Mode Support

**Current:** Hardcoded `'mode' => 2`  
**Required:**
```php
$mode = $this->input->get('mode') ?? 2;
$params = [
    'mode' => $mode,
    'date_start' => $this->input->get('date_start'),
    'date_end' => $this->input->get('date_end'),
    'pickup_lat' => $this->input->get('pickup_lat'),
    'pickup_long' => $this->input->get('pickup_long'),
    'pickup_name' => $this->input->get('pickup_name'),
    'pickup_detail' => $this->input->get('pickup_detail')
];
// Store in session for later steps
$this->session->set_userdata('car_search_params', $params);
```

### 4.3 `display_price($id_car)` — Dynamic Mode + Driver

**Current:** Hardcoded `'mode' => 2`  
**Required:**
```php
$mode = $this->input->get('mode') ?? 2;
$driver = ($mode == 2) ? 0 : 1; // Mode 2 = no driver
$params = [
    'mode' => $mode,
    'date_start' => $this->input->get('date_start'),
    'date_end' => $this->input->get('date_end'),
    'id_car' => $id_car,
    'driver' => $driver
];
```

### 4.4 `booking_step1()` — NEW Method

Displays the "Your Information" form (Step 1 of 3). Requires token check.

**Logic:**
1. Check `$this->session->userdata('token')` — redirect to login if empty
2. Read `car_selected` from session (set during display_price)
3. Load `car_booking_step1.php` view with car info, price data, and mode
4. On form POST: store form data in `car_booking_details` session, redirect to step2

### 4.5 `booking_step2()` — NEW Method

Displays the "Review" page (Step 2 of 3). Read-only summary of all entered data.

**Logic:**
1. Read `car_booking_details` and `car_selected` from session
2. Load `car_booking_step2.php` view
3. "Continue to payment" button redirects to `car_payment_methods`

### 4.6 `create()` — Refactored for Dynamic Mode

**Current:** Hardcoded `'mode' => 2`, reads from POST directly  
**Required:** Read from session, build mode-specific payload:

```php
$selected = $this->session->userdata('car_selected');
$details = $this->session->userdata('car_booking_details');
$mode = $selected['mode'];

$bookingData = [
    "mode" => $mode,
    "date_start" => $selected['date_start'],
    "date_end" => $selected['date_end'],
    "id_car" => $selected['id_car'],
    "driver" => $selected['driver'],
    // ... guest info from $details
    // ... pickup/dropoff from $details
    "notes" => $details['notes'] ?? '',
    "free_night" => 0
];
```

---

## 5. View Specifications

### 5.1 `search_car.php` — Add Mode Selection

**Add to search form (before date fields):**
- Three mode selection buttons/tabs: "With Driver" | "Without Driver" | "Airport Transport"
- Hidden input `<input type="hidden" name="mode" value="1">` updated by JS on click
- Mode selection should visually highlight the active option

**Mode-specific field behavior:**
- **Mode 1 (With Driver):** Show pick-up location fields (current behavior)
- **Mode 2 (Without Driver):** Show pick-up location fields (same as mode 1)
- **Mode 3 (Airport):** Show "From" and "To" location fields (airport ↔ destination)

### 5.2 `car_detail.php` → Rename/Refactor to Display Price Page

Based on mockups, this page should show:

**Left Column (col-lg-8):**
- Car image + name + specs (seats, fuel type, transmission, engine CC)
- "With driver" / "Without driver" / "Airport transfer" badge
- **Service Includes** list (mode-specific):
  - Mode 2: Car, Driver, Pickup according to location, Taxes, Free pickup/drop-off in Area
  - Mode 3: Car, Pickup according to location, Taxes, Free pickup/drop-off in Area
  - Mode 1: Car, Driver, Airport pickup, Taxes
- **Service Excludes** list (mode-specific):
  - Mode 2: Fuel Charges, Parking fees, Toll fees, Driver's meals, Overtime, Entrance tickets, Tips
  - Mode 3: Fuel Charges, Parking fees, Toll fees, Driver
  - Mode 1: Fuel Charges, Parking fees, Toll fees
- **Rent Policy** (collapsible accordion):
  - Mode 2: "12 hours per day, overtime Rp 50,000/hr, driver accommodation Rp 150,000/night"
  - Mode 3: "24 hours per day, overtime Rp 50,000/hr"
  - Mode 1: Specific airport transfer terms
- **Cancellation Policy** (collapsible accordion) — same for all modes
- **Total Price** summary at bottom

**Right Column (col-lg-4):**
- **Rental Zone Area** sidebar with zone map image
- Inside Town / Outside Town zone listings
- **Price Detail** box: `N days x 1 unit = Rp X`, Taxes = Included, Service Fees = Rp Y
- "View Car" button → navigates to `booking_step1`

### 5.3 `car_booking_step1.php` — NEW View (Your Information)

**Step Progress Bar:** ① Your Information → ② Review → ③ Payment

**Left Column (col-lg-7):**
- **Contact Details** section:
  - Title (Mr./Mrs./Ms. dropdown) + Fullname
  - Email
  - Country Code dropdown + Mobile Number
- **Rent Details** section (mode-specific):
  - **Mode 1 (Airport):** From location, To location, Date, Time, Notes
  - **Mode 2 (With Driver):** Pick-up Location + Time, Drop-off Location + Time, Zone Location dropdown, Location notes
  - **Mode 3 (Without Driver):** Pick-up Location + Time, Drop-off Location + Time, Zone Location dropdown, Location notes
- **Car Rental Special Request** (optional textarea)
- **Rent Policy** (collapsible)
- **Cancellation Policy** (collapsible)
- "Continue" button

**Right Column (col-lg-5):**
- Car image + name
- Mode badge ("With driver" / "Without driver" / "Airport transfer")
- Start Date / End Date
- **Detail Price** (all values from `display_price` API response — no frontend calculation):
  - `$price_data->night` days x 1 unit = Rp `$price_data->price`
  - Taxes = Included (from API)
  - Service Fee = Rp `$price_data->service_charge`
- **Grand Total** = Rp `$price_data->total`

### 5.4 `car_booking_step2.php` — NEW View (Review)

**Step Progress Bar:** ① Your Information → ② Review → ③ Payment

**Left Column (col-lg-7) — Read-only display:**
- **Contact Details:** Name, Email, Mobile number (from session)
- **Pick-up Details:** Location, Time
- **Drop-off Details:** Location, Time
- **Car Rental Special Request** (if filled)

**Right Column (col-lg-5):**
- Same price summary card as Step 1 (reads `price_data` from session — all backend-calculated values)
- "Continue to payment" button → navigates to payment methods

### 5.5 Payment Integration

The car rental payment should follow the **exact same pattern** as room booking:

1. Store `car_payment_data` in session (at end of step 2) — this includes `price_data` from the backend API
2. Redirect to a car-specific payment methods page (or reuse `payment_methods.php` with conditional rendering)
3. Payment methods page reads session data and displays the **backend-calculated** price breakdown (no frontend computation)
4. On "Proceed to Payment" → call `Car_rental/create` which:
   - POSTs to `booking_car/create` → gets `booking_id`
   - POSTs to `booking_car/pay` with `id` + `method` → gets `payment_page_url`
   - Redirects user to payment gateway

> **Note:** The payment charge (admission fee per payment method) may still be calculated on the frontend for display purposes, following the same pattern as `payment_methods.php` (bank=15000, qris=1%, cc=3.9%). Confirm with backend if this is also returned by the API.

---

## 6. Cancellation Policy (All Modes)

```
- Cancellations submitted more than 48 hours before pick-up: 100% refund
- Cancellations submitted within 48 to 24 hours before pick-up: 75% refund
- Cancellations submitted within 24 to 6 hours before pick-up: 50% refund
- Cancellations submitted less than 6 hours before pick-up: no refund
- No refunds during high season dates (H-7 to H+7 of Christmas, New Year, and Eid holidays)
```

---

## 7. Rent Policy by Mode

### Mode 1 (With Driver)
- Rental duration per day is 12 hours
- Overtime charged at Rp 50,000 per hour; if overtime exceeds 10 hours, a full day's charge applies
- Driver accommodation costs Rp 150,000 per night (if vehicle and driver are used past 23:59 WITA)
- *This addition doesn't include driver accommodation*

### Mode 2 (Without Driver)
- Rental duration per day is 24 hours
- Overtime charged at Rp 50,000 per hour
- If overtime exceeds 10 hours, a full day's charge applies
- *This addition doesn't include driver accommodation*

### Mode 3 (Airport Transport)
- To be confirmed with backend team

---

## 8. Mockup Reference Map

| Mode | Page | File |
|------|------|------|
| Airport Transport | Search | `rentcar/airport_transfer/airport_trf_getCar.png` |
| Airport Transport | Display Price | `rentcar/airport_transfer/airport_trf_displayPrice.png` |
| Airport Transport | Step 1 | `rentcar/airport_transfer/airport_trf_step_to_booking1.png` |
| Airport Transport | Step 2 | `rentcar/airport_transfer/airport_trf_step_to_booking2.png` |
| With Driver | Search | `rentcar/with_driver/rentcar_with_driver_getCar.png` |
| With Driver | Display Price | `rentcar/with_driver/rentcar_with_driver_displayPrice.png` |
| With Driver | Step 1 | `rentcar/with_driver/rentcar_without_driver_step1.png` |
| With Driver | Step 2 | `rentcar/with_driver/rentcar_with_driver_step2.png` |
| Without Driver | Search | `rentcar/without_driver/rentcar_without_driver_getCar.png` |
| Without Driver | Display Price | `rentcar/without_driver/rentcar_without_driver_displayPrice.png` |
| Without Driver | Step 1 | `rentcar/without_driver/rentcar_without_driver_step1.png` |
| Without Driver | Step 2 | `rentcar/without_driver/rentcar_without_driver_step2.png` |

---

## 9. File Inventory

### Existing Files (to modify)
| File | Changes Required |
|------|-----------------|
| `controllers/Car_rental.php` | Add dynamic mode, session management, new booking_step1/step2 methods |
| `views/search_car.php` | Add mode selection tabs, mode-specific form fields |
| `views/car_detail.php` | Refactor to match display_price mockup (service lists, zones, policies) |

### New Files (to create)
| File | Purpose |
|------|---------|
| `views/car_booking_step1.php` | Step 1: Contact + Rent Details form |
| `views/car_booking_step2.php` | Step 2: Review page (read-only) |
| `views/car_payment_methods.php` | Payment method selection (or extend existing) |

---

## 10. Implementation Priority Order

1. **Controller: Dynamic mode parameter** — unblock all 3 modes
2. **Search view: Mode selection UI** — let users pick their rental type
3. **Display price view: Full redesign** — match mockup with service lists, zones, policies
4. **New Step 1 view** — booking form with mode-specific fields
5. **New Step 2 view** — review summary page
6. **Session management** — persist state across all steps
7. **Payment integration** — car-specific payment flow
8. **Polish** — responsive layout, error handling, edge cases

---

## 11. Key Architectural Decisions

| Decision | Rationale |
|----------|-----------|
| Use session storage for multi-step state | Consistent with room booking pattern in `Cek.php` |
| Mode drives UI conditionals via PHP `if/switch` | Simple, server-rendered approach matching existing codebase |
| Reuse `template.php` for all car pages | Maintains consistent header/footer/nav |
| Single controller handles all steps | Follows existing `Cek.php` pattern where one controller owns the flow |
| Driver param derived from mode | `mode=2` → `driver=0`; all others → `driver=1` |

---

## 12. Open Questions (Pending Backend Confirmation)

- [ ] Confirm Mode 3 (Airport Transport) specific API parameters
- [ ] Confirm zone data source — is it returned by API or hardcoded?
- [ ] Confirm Rent Policy content for Mode 3
- [ ] Confirm if `booking_car/pay` accepts a `method` parameter (like room `payment/pay/mhi`)
- [ ] Confirm the exact response structure of `booking_car/create` and `booking_car/pay`

---

## 13. UI/UX Architecture — Parity Implementation (Completed)

### 13.1 Design System Decisions

| Decision | Rationale |
|----------|-----------|
| Custom CSS over Bootstrap overrides | Bootstrap's pre-built components (sidebar, list-group) didn't match the mockup layouts. Custom CSS classes prefixed with `car-` and `booking-` ensure no style conflicts. |
| Inline `<style>` blocks per view | Each view owns its styling. Avoids global CSS pollution and keeps each page self-contained for maintenance. |
| Emoji icons for lightweight field icons | Avoids extra icon font dependencies (FontAwesome/Material). Can be swapped for SVGs later. |
| Sticky sidebar on desktop | Price summary card uses `position: sticky; top: 80px;` to keep it visible during scrolling on step 1 and step 2 pages. |

### 13.2 Search Page (`search_car.php`) — Layout

**Before:** Sidebar (col-3) + List view (col-9) layout with stacked mode tabs in sidebar.  
**After:** Full-width horizontal search bar below hero banner + 3-column card grid.

Key classes:
- `.car-search-section` — Houses the floating search card below the hero
- `.car-mode-selector` — Inline radio button row (With Driver | Without Driver | Airport Transport)
- `.car-search-row` — Horizontal row of search fields with `display: flex`
- `.car-results-grid` — `display: grid; grid-template-columns: repeat(3, 1fr);`
- `.car-card` — Individual car card with image, brand, name, specs, price, and "View Car" button

Mode-specific field toggling:
- `#searchFieldsDriver` — Shown for modes 1 & 2 (Pick-up Location, Days, Time, Date)
- `#searchFieldsAirport` — Shown for mode 3 (From, [swap], To, Time, Date)

### 13.3 Booking Step 1 (`car_booking_step1.php`) — Layout

Key classes:
- `.step-progress-bar` / `.step-circle` / `.step-connector` — Step indicator at top
- `.step-divider` — Gradient line showing progress (33% blue = step 1)
- `.booking-section` / `.booking-section-body` — Form section containers with light gray bg
- `.booking-field` / `.booking-input` — Standardized form controls
- `.booking-accordion` — Collapsible policy sections
- `.booking-summary-card` — Right sidebar with car image, dates, and price breakdown
- `.car-continue-btn` — Dark navy submit button matching mockup

### 13.4 Booking Step 2 (`car_booking_step2.php`) — Layout

Key classes:
- `.step-divider-2` — Gradient line showing progress (66% blue = step 2)
- `.review-card` — Light gray card for read-only data display
- `.review-label` — Blue text labels for data fields
- `.review-value` — Dark text for field values
- Uses same `.booking-summary-card` as step 1 for consistency

### 13.5 Responsive Breakpoints

| Breakpoint | Search Grid | Search Fields | Summary Card |
|-----------|-------------|---------------|--------------|
| ≥992px | 3 columns | Horizontal row | Sticky sidebar |
| 768–991px | 2 columns | Wrapped, stacked | Static (below form) |
| ≤575px | 1 column | Fully stacked | Static (below form) |

---

## 14. Google Maps API Integration

### 14.1 API Configuration

- **API Key:** `book_config.php` → `google_maps_api_key`
- **Libraries:** `places` (Autocomplete)
- **Controller:** `Car_rental.__construct()` loads config, passes key to views

### 14.2 Autocomplete Fields

| Page | Field | Input ID | Captures |
|------|-------|----------|----------|
| Search | Pick-up (modes 1&2) | `pickup_name_input` | `pickup_lat`, `pickup_long` |
| Search | Airport From (mode 3) | `airport_from_input` | `pickup_lat`, `pickup_long` |
| Search | Airport To (mode 3) | `airport_to_input` | `pickup_detail` |
| Step 1 | Pick-up Location | `step1_pickup_input` | `pickup_lat`, `pickup_long` |
| Step 1 | Drop-off Location | `step1_dropoff_input` | `dropoff_lat`, `dropoff_long` |

---

## 15. WCAG 2.1 AA Compliance

| Criterion | Implementation |
|-----------|----------------|
| 1.1.1 Non-text | Emoji icons: `aria-hidden="true"` |
| 1.3.1 Relationships | All inputs: `id` + `<label for="">` |
| 2.1.1 Keyboard | Radios, buttons, accordions: Enter/Space handlers |
| 2.4.1 Bypass Blocks | Skip-to-content in `withoutfoothead.php` |
| 2.4.7 Focus Visible | `:focus-visible` outlines on all interactive elements |
| 4.1.2 Name/Role/Value | `fieldset/legend`, `role="radiogroup"`, `aria-expanded` |

---

## 16. Booking Page Navigation

| Page | Template | Nav Bar | Back Button → |
|------|----------|---------|--------------|
| Search | `template.php` | ✅ | N/A |
| Car Detail | `template.php` | ✅ | N/A |
| Step 1 | `withoutfoothead.php` | ❌ | Car Details |
| Step 2 | `withoutfoothead.php` | ❌ | Step 1 |
| Payment | `withoutfoothead.php` | ❌ | Step 2 |

---

## 17. Location Coordinates (from Google Maps Autocomplete)

Latitude and longitude values are **no longer hardcoded**. They are populated exclusively from the Google Maps Places Autocomplete `place_changed` event when the user selects an exact location.

- **Search form:** Hidden fields `pickup_lat` and `pickup_long` start empty and are filled when the user picks a location from the autocomplete dropdown.
- **Form validation:** Submission is blocked with an alert if coordinates are missing, prompting the user to select a location from autocomplete suggestions.
- **Booking Step 1:** Coordinates from the search step are carried forward via session; autocomplete on step 1 updates `pickup_lat`/`pickup_long` and `dropoff_lat`/`dropoff_long`.

> **Note:** The Google Maps API key must have Places API and Maps JavaScript API enabled with billing active for autocomplete to function.

---

## 18. Zone Map Modal

The `baliZoneMaps.png` image in `car_detail.php` is clickable and opens in a fullscreen modal overlay:

- **Open:** Click the zone map image or press Enter when focused
- **Close:** Click the ✕ button, click the overlay, or press Escape
- **Accessibility:** `role="dialog"`, `aria-modal="true"`, focus trapped on close button

---

## 19. SVG Icon Mapping (Service Include/Exclude)

All service icons are sourced from `rentcar/svgs/`:

| Service Item | SVG File | Section |
|-------------|----------|---------|
| Car | `car.svg` | Include |
| Driver | `driver.svg` | Include / Exclude (mode 2) |
| Pickup location | `pickup.svg` | Include |
| Taxes | `taxes.svg` | Include |
| Free pickup/drop-off | `free_pickup_dropoff.svg` | Include |
| Fuel Charges | `fuels.svg` | Exclude |
| Parking fees | `parking.svg` | Exclude |
| Toll fees | `toll.svg` | Exclude |
| Driver's meals | `driver_meal.svg` | Exclude (mode 1) |
| Overtime charges | `overtime.svg` | Exclude (mode 1) |
| Entrance tickets | `ticket_entrance.svg` | Exclude (mode 1) |
| Tips | `tip.svg` | Exclude (mode 1) |

---

## 20. DRY CSS Architecture

Shared booking styles have been extracted to `asset/css/custom.css` (loaded by both `template.php` and `withoutfoothead.php`).

### Shared Styles (in `custom.css`)
| CSS Block | Classes |
|-----------|---------|
| Back Button Topbar | `.car-booking-topbar`, `.car-back-btn` |
| Step Progress Bar | `.step-progress-bar`, `.step-progress-inner`, `.step-item`, `.step-circle`, `.step-label`, `.step-connector` |
| Step Dividers | `.step-divider`, `.step-divider-2`, `.step-divider-3` |
| Continue Button | `.car-continue-btn` |
| Booking Summary Card | `.booking-summary-card`, `.booking-summary-*` |
| WCAG Utilities | `.sr-only`, focus-visible states |

### Page-Specific Styles (remain in `<style>` blocks)
| File | Unique Styles |
|------|---------------|
| `car_booking_step1.php` | Booking form sections, form fields, accordions, map preview |
| `car_booking_step2.php` | Review cards, review fields, review labels |
| `car_payment_methods.php` | Payment method options, bank logos, price breakdown |
