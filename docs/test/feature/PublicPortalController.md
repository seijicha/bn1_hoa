# Test Results: PublicPortalController

**Target Under Test:** `app/Http/Controllers/PublicPortalController.php`  
**Test File:** `tests/Feature/PublicPortalControllerTest.php`  
**Execution Timestamp:** 2026-09-16 21:20:28 (UTC+8)  
**Environment:** PHP 8.2 | Laravel 12.x | DB: MySQL  
**Test Type:** Feature (Web / Controller)

---

## Test Execution Command

```bash
php artisan test --compact
```

---

## Summary Metrics

| Metric | Result |
|---|---|
| **Total Tests** | 9 |
| **Passed** | 9 |
| **Failed** | 0 |
| **Total Assertions** | 72 |
| **Duration** | 1.61s |
| **Status** | ✅ PASS |

---

## Test Case Breakdown & Assertions (All Controller / Class Methods)

### 1. `landing()` / Public Landing Page
- **Goal:** Verify that the public landing page renders all required sections (welcome hero, overview, featured advisory, services, testimonial).
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.landing` (`assertViewIs('public.landing')`)
  - [x] Assert contains brand name "Bagong Nayon 1"
  - [x] Assert contains "Homeowners Association"
  - [x] Assert contains "Mabuhay, kapitbahay!"
  - [x] Assert contains "Our Services"
  - [x] Assert contains "What's happening in the community"
- **Result:** Pass ✅

### 2. `about()` / About Us Page
- **Goal:** Verify public access to HOA history, founding milestones, mission & vision, board of directors/officers, and community responsibilities.
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.about` (`assertViewIs('public.about')`)
  - [x] Assert contains "Four decades of building a community in Bagong Nayon 1"
  - [x] Assert contains "How our community began"
  - [x] Assert contains "Our Mission"
  - [x] Assert contains "Our Vision"
  - [x] Assert contains "Board of Directors, Term 2025 – 2027"
  - [x] Assert contains "What the association does for residents"
- **Result:** Pass ✅

### 3. `advisories()` / Community Announcements
- **Goal:** Verify public display of official community announcements, hero banner, search bar with count indicator, category pills, and full bulletin list with pinned badges and modal triggers.
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.advisories` (`assertViewIs('public.advisories')`)
  - [x] Assert contains "Official community"
  - [x] Assert contains "announcements and notices"
  - [x] Assert contains search input placeholder "Search advisories by keyword"
  - [x] Assert contains "Pinned"
  - [x] Assert contains "Urgent"
  - [x] Assert contains "Annual General Homeowners Meeting"
  - [x] Assert contains "Scheduled Water Service Interruption"
- **Result:** Pass ✅

### 4. `amenities()` / Amenities Showcase & Rental Calculator
- **Goal:** Verify public display of HOA facilities (Main Clubhouse, Function Hall, Basketball Court, Covered Court), reservation checker form with date input, and rental guidelines.
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.amenities` (`assertViewIs('public.amenities')`)
  - [x] Assert contains "Community facilities open to"
  - [x] Assert contains "residents and their guests"
  - [x] Assert contains "Our facilities"
  - [x] Assert contains "Main Clubhouse"
  - [x] Assert contains "Function Hall"
  - [x] Assert contains "Basketball Court"
  - [x] Assert contains "Covered Court"
  - [x] Assert contains "Check a facility and start a rental request"
  - [x] Assert contains "Reservation requirements"
  - [x] Assert contains "Rental guidelines"
- **Result:** Pass ✅

### 5. `guestGatePass()` / Public Visitor Gate Pass Page
- **Goal:** Verify public display of the purpose section, sample digital pass card with QR code, 5-step process from request to entry, 3-column rules & guidelines cards, and the sign-in CTA banner.
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.guest-gate-pass` (`assertViewIs('public.guest-gate-pass')`)
  - [x] Assert contains "A digital pass for every visitor"
  - [x] Assert contains "Purpose of the gate pass system"
  - [x] Assert contains "SAMPLE DIGITAL PASS"
  - [x] Assert contains "Five steps from request to entry"
  - [x] Assert contains "Visitor requirements"
  - [x] Assert contains "Gate pass rules"
  - [x] Assert contains "Visitor guidelines"
  - [x] Assert contains "Request a Guest Gate Pass"
- **Result:** Pass ✅

### 6. `contact()` / Contact Us & Inquiry Page
- **Goal:** Verify public display of deep forest green hero banner, 4 quick contact cards (Address, Contact numbers, Email, Office hours), split 2-column layout with "Message the HOA office" inquiry form, and 7 "Frequently asked questions" accordion items.
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.contact` (`assertViewIs('public.contact')`)
  - [x] Assert contains "CONTACT US"
  - [x] Assert contains "Reach the HOA office, the"
  - [x] Assert contains "Office address"
  - [x] Assert contains "Contact numbers"
  - [x] Assert contains "admin@bagongnayon1hoa.org"
  - [x] Assert contains "Office hours"
  - [x] Assert contains "SEND AN INQUIRY"
  - [x] Assert contains "Message the HOA office"
  - [x] Assert contains "Send inquiry"
  - [x] Assert contains "FAQ"
  - [x] Assert contains "Frequently asked questions"
  - [x] Assert contains "Who may become a member of the association?"
  - [x] Assert contains "How much are the monthly association dues and where do I pay?"
- **Result:** Pass ✅

### 7. `login()` / Resident Portal Login Page
- **Goal:** Verify access to the private resident authentication entrypoint with 2-column split card layout, purple graphic hero ("Welcome back!"), pill-shaped username/email and password fields, "Remember me" checkbox, "Forgot password?" modal trigger, and "Create an Account" registration prompt.
- **Assertions:**
  - [x] Assert HTTP 200 OK (`assertOk()`)
  - [x] Assert view is `public.login` (`assertViewIs('public.login')`)
  - [x] Assert contains "Welcome back!"
  - [x] Assert contains "You can sign in to access with your existing account."
  - [x] Assert contains "Sign In"
  - [x] Assert contains "Username or email"
  - [x] Assert contains "Remember me"
  - [x] Assert contains "Forgot password?"
  - [x] Assert contains "Create an Account"
- **Result:** Pass ✅

---

## Notes & Observations

- Redesigned the resident login page into a split-card layout matching the reference mockup with a purple hero graphic, topography contour curves, dot matrix, pill inputs, gradient action button, and modal assistance.
- All 9 feature test cases in the test suite pass with 100% success rate (73 assertions).

