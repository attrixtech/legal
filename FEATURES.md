# thrumble.legal — Complete Feature Guide

> **Brand:** Thrumble (`thrumble.legal`)  
> **Product Category:** Advocate & Law Firm Practice Management System  
> **Target Market:** Independent Advocates, Litigation Chambers, and Boutique Law Firms in India  
> **Important Scope Notice:** `thrumble.legal` is an internal chamber & practice management tool. It does **not** perform electronic court filing (e-Filing) or claim live authenticated integration with the Indian eCourts portal. However, it does integrate with the **public AWS Registry of Open Data** archive of Indian Supreme Court and High Court judgments for legal precedent research.

---

## 1. Executive Overview

**thrumble.legal** is a web-based Advocate & Law Firm Practice Management System built on **Laravel 13** and **Bootstrap 5**, engineered for the day-to-day operational, courtroom, research, and financial needs of Indian legal practitioners.

It unifies client onboarding, litigation case files, daily court cause lists, judicial hearing logs, team tasks, categorized legal documents, fee invoicing, duplicate-safe payment receipts, out-of-pocket chamber expenses, a consolidated practice calendar, Supreme Court & High Court precedent research, and printable/CSV-exportable financial reports inside a compact, responsive interface.

### Ideal Target Business in India
- **Independent Advocates & Senior Counsel** managing active dockets across High Courts, District & Sessions Courts, Family Courts, and Tribunals (NCLT, Consumer Commissions).
- **Boutique & Mid-Size Litigation Chambers (2–15 lawyers/clerks)** needing centralized case tracking, hearing next-date synchronization, Vakalatnama/pleading storage, and fee/expense accounting.

### Core Value Proposition
- **Zero-Clutter Chamber Operations:** Compact 12.5–13px UI tailored for high-density legal tables, instant search, and fast courtroom updates.
- **Automated Case-Hearing Sync:** Recording or updating a hearing's `next_hearing_date` automatically synchronizes the parent case's `next_hearing_date` via Eloquent model lifecycle hooks.
- **Built-in Indian Legal Precedent Research:** One-click synchronization of public Supreme Court of India and 25 State High Court judgments (metadata, headnotes, CNR, coram, disposal nature, and inline PDF viewer) from AWS Open Data S3 without requiring an AWS account.
- **Duplicate-Safe Legal Accounting:** Database transactions combined with unique `idempotency_key` enforcement prevent accidental double-posting of client fee payments, while automatically recalculating invoice balances and statuses.

### Quick Codebase Metrics
| Metric | Verified Count / Value |
|---|---|
| **Functional Modules** | 13 (Dashboard, Clients, Cases, Hearings, Tasks, Documents, Invoices, Payments, Expenses, Calendar & Appointments, Case Precedents, Reports & Exports, Settings) |
| **Eloquent Models** | 15 (`User`, `Setting`, `Client`, `Court`, `CaseCategory`, `LegalCase`, `Hearing`, `Task`, `Document`, `Invoice`, `Payment`, `Expense`, `Appointment`, `ActivityLog`, `LegalPrecedent`) |
| **Controllers** | 15 feature controllers (`Auth`, `Dashboard`, `Client`, `Case`, `Hearing`, `Task`, `Document`, `Invoice`, `Payment`, `Expense`, `Calendar`, `Appointment`, `Precedent`, `Report`, `Setting`) |
| **HTTP Web Routes** | 79 application routes in `routes/web.php` (+ Laravel `/up` health route = 80 total) |
| **Artisan Console Commands** | 1 custom command (`precedents:sync`) + default `inspire` |
| **Database Migrations** | 19 migration files (16 application migrations creating 13 app tables + 3 Laravel core tables) |
| **Authentication / Roles** | 1 session guard (`web`); 4 schema-defined role values (`admin`, `advocate`, `paralegal`, `staff`) |
| **Core Stack** | PHP `^8.3`, Laravel `^13.17`, MySQL/MariaDB or SQLite, Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Blade, Vanilla JS |

---

## 2. Technology Stack & Architecture

Verified directly from `composer.json`, `package.json`, `bootstrap/app.php`, `config/`, and `resources/views/layouts/app.blade.php`:

| Layer | Technology / Package | Notes |
|---|---|---|
| **Language & Framework** | PHP `^8.3`, Laravel Framework `^13.17`, Laravel Tinker `^3.0` | Standard MVC architecture with Eloquent ORM, Blade views, and Form Request validation |
| **Frontend UI** | Bootstrap `5.3.3` + Bootstrap Icons `1.11.3` (vendored locally in `public/vendor/`) | Compact fixed dark-navy sidebar (`#0f172a`, 240px) + sticky white topbar + Quick Action dropdown + responsive mobile drawer |
| **Build Tooling (`package.json`)** | Vite `^8.0.0`, Tailwind CSS `^4.0.0`, `@tailwindcss/vite`, `laravel-vite-plugin`, `concurrently` | Present in `package.json` and `resources/css/app.css`, while active Blade layouts directly load vendored `public/vendor/bootstrap` assets (no Node build required at runtime) |
| **Authentication & Security** | Laravel `web` session guard (`auth` middleware), CSRF protection, Bcrypt password hashing (`BCRYPT_ROUNDS=12`) | Guest redirect to `/login`; session regeneration on login and invalidation on logout |
| **Database** | SQLite (`.env.example` default) or MySQL / MariaDB (`README.md` / `INSTALLATION.md`) | Foreign key constraints, indexed date/status columns, `SoftDeletes` on `clients`, `cases`, and `invoices` |
| **PDF & Print Support** | Browser `window.print()` with dedicated `@media print` CSS + remote S3 PDF proxy streaming | No Composer PDF library (`dompdf`/`snappy`) installed; invoices, receipts, and all 7 reports render print-ready PDF views (`no-print` hides chrome). Precedent PDFs stream inline via Laravel `Http` client |
| **Spreadsheet Exports** | Native PHP `fputcsv()` via `Symfony\Component\HttpFoundation\StreamedResponse` | Streams downloadable `.csv` files (`Content-Type: text/csv`) across all 7 analytical reports without external Excel libraries |
| **External HTTP Integration** | Laravel HTTP Client (`Illuminate\Support\Facades\Http`) with `Http::pool()` concurrency | Queries public AWS S3 Open Data XML listings and JSON judgment metadata for SC and 25 High Courts |
| **Caching, Sessions & Queues** | Database-backed sessions, cache, and queue tables (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`) | Application settings cached for 3,600 seconds under cache key `app_settings` |
| **Testing & Dev Tools** | PHPUnit `^12.5.12`, Laravel Pint `^1.27`, Laravel Pail `^1.2.5`, Mockery, Faker, Collision | Feature test suite in `tests/Feature/ThrumbleLegalTest.php` using `RefreshDatabase` |

---

## 3. User Roles & Access Control

### Authentication & Guards
- **Guard:** `web` session guard (`config/auth.php`) backed by `App\Models\User` (`EloquentUserProvider`).
- **Route Protection:** All practice, billing, precedent, report, and settings routes are grouped behind Laravel's `auth` middleware (`routes/web.php`). Unauthenticated requests redirect to `/login` (`bootstrap/app.php`).
- **Session Lifecycle:** Login (`AuthController::login`) validates email/password, supports `"Remember me"` persistent cookies, regenerates the session ID, and logs `'login'` to `activity_logs`. Logout invalidates the session, regenerates the CSRF token, and logs `'logout'`.

### Roles Defined in Database & Models
The `users` table (`2026_11_25_000001_add_fields_to_users_table.php`) stores:
- `role` (`string(30)`, default `'advocate'` — documented values: `admin`, `advocate`, `paralegal`, `staff`)
- `phone`, `designation`, `avatar`, `status` (default `'active'`)

`App\Models\User` defines:
- `isAdmin(): bool` — returns `true` when `$this->role` is `'admin'` or `'advocate'`.
- Seeded demo accounts (`DatabaseSeeder`):
  - `advocate@thrumble.legal` (`role: 'admin'`, Senior Advocate)
  - `meera@thrumble.legal` (`role: 'advocate'`, Associate Counsel)

> **Access Control Implementation Note:** While the `role` column, `User::isAdmin()` helper, and seeded `admin`/`advocate` accounts exist, **no role-based middleware, Laravel Gates, or Model Policies are currently wired to routes or controllers**. Every authenticated user has full access to all modules, financial records, confidential documents, and firm settings, and there is no staff/user creation UI in the application.

---

## 4. Detailed Module-by-Module Feature Breakdown

### 4.1 Practice Dashboard (`DashboardController`)
- **Primary KPI Stat Cards:**
  - **Active Cases:** Count of cases where `status` is not `disposed` or `closed`.
  - **Today's Hearings:** Count of `hearings` scheduled for `Carbon::today()`.
  - **Upcoming Hearings (7 Days):** Scheduled hearings between tomorrow and `+7 days` (top 6 displayed).
  - **Month Collections:** Sum of `completed` payments within the current calendar month (formatted with configured currency symbol, default `₹`).
- **Today's Court Schedule Table:** Displays hearing time, linked case number & title, court room & presiding judge, purpose badge, hearing status (`Scheduled`, `Concluded`, `Adjourned`, etc.), and direct `Update` link to edit proceedings.
- **Upcoming 7-Day Cause List:** Quick cards with date/time, case number, client name, purpose, and direct view link.
- **6-Month Financial Performance Table:** Computes rolling 6-month inflow (`completed` payments), outflow (`expenses`), and net practice income (`income - expense`), plus total pending receivable balance across all `unpaid`/`partially_paid` invoices.
- **Overdue & Pending Invoices Widget:** Top 5 unpaid/partially paid invoices ordered by earliest `due_date`, with one-click `Collect` button pre-filling payment entry.
- **Pending Tasks & Deadlines Widget:** Top 5 `pending`/`in_progress` tasks ordered by `due_date` with one-click checkbox toggle (`PATCH /tasks/{task}/toggle`) and overdue red highlighting.
- **Recent System Activity Feed:** Latest 8 `ActivityLog` records showing action description, user attribution, and relative timestamps.
- **Category Breakdown Query:** Controller also computes top 5 `cases` counts grouped by `CaseCategory` (`$categoryBreakdown`) for dashboard analytics.

### 4.2 Client Management (`ClientController`, `Client`)
- **Auto-Generated Client Codes:** `Client::generateClientCode()` generates sequential annual codes in the format `CLI-YYYY-XXXX` (scanning `withTrashed()` so deleted records never cause collisions).
- **Client Types:** `individual`, `corporate`, `organization` (NGO/Trust), `government`.
- **Captured Fields:** Full/entity name, client type, primary phone (required), alternate phone/WhatsApp, email, company/firm name, `tax_id` (PAN / GST / Tax ID), emergency contact, full street address, city, state, postal/PIN code, confidential advocate notes, and status (`active` / `inactive`).
- **Search & Filtering:** Server-side search across `name`, `client_code`, `phone`, `email`, and `company_name`, plus filters by `client_type` and `status`, paginated at 15 records/page with case counts (`withCount('cases')`).
- **Client 360° Profile (`clients.show`):**
  - 4 financial/matter summary KPIs using model accessors: Total Cases, `total_billed` (sum of client invoices), `total_paid` (sum of `completed` payments), and `outstanding_balance` (`max(0, total_billed - total_paid)`).
  - 4 interactive tabs: **Cases**, **Invoices**, **Payment History** (with inline receipt print button), and **Documents** (with preview/download and quick upload pre-linked to the client).
  - Quick action buttons to **Add Case**, **New Invoice**, or **Record Payment** pre-selected for that client.
- **Soft Deletes & Audit Logging:** Uses `SoftDeletes` and records `created`, `updated`, and `deleted` events to `activity_logs`.

### 4.3 Case Management (`CaseController`, `LegalCase`, `Court`, `CaseCategory`)
- **Auto-Generated File Numbers:** `LegalCase::generateCaseNumber()` generates unique annual references (`TL-YYYY-XXXX`, scanning `withTrashed()`).
- **Court & Category Master Data:** Links to `courts` (`name`, `court_type` in `supreme`, `high`, `district`, `sessions`, `magistrate`, `family`, `tribunal`, `special`, `bench_or_room`, `city`, `state`) with an optional fallback `court_name` text field, and `case_categories` (`name`, `code`, `color` hex badge).
- **Litigation Particulars:** Case title, client link, court registration/suit number (e.g., `CS(OS) 412/2026`), 16-character CNR number, plaintiff/petitioner, defendant/respondent, opposite party advocate/law firm, presiding judge, applicable Acts & Sections (e.g., `NI Act Sec 138`, `BNS Sec 318 / IPC 420`), filing date, next hearing date, priority (`low`, `medium`, `high`, `urgent`), procedural stage text, total agreed professional fee, case facts summary, and prayers/relief sought.
- **9-Stage Status Lifecycle:**
  `pre_filing` → `active` → `hearing` → `evidence` → `arguments` → `order_reserved` → `disposed` → `appealed` → `closed`.
- **Quick Status & Stage Transition:** Dedicated `PATCH /cases/{case}/status` endpoint on the case detail page updates `status` and `stage` and records a `status_changed` audit log entry.
- **Multi-File Initial Attachments:** On case creation (`CaseController::store`), wrapped in a `DB::beginTransaction()` block, users can upload multiple initial files (`attachments[]`, max 20 MB each; `pdf, doc, docx, jpg, jpeg, png, txt, zip`), automatically saved to `public/case_documents` and indexed in `documents` under category `pleading`.
- **Search & Multi-Filter Listing:** Searches across `case_number`, `case_title`, `registration_number`, `cnr_number`, `plaintiff`, `defendant`, `opposite_party_advocate`, and linked client `name`/`phone`; filters by `status`, `category_id`, `court_id`, and `priority`.
- **Comprehensive Case Workspace (`cases.show`):**
  - Top metric cards: Next Hearing Date, Effective Court & Forum, Agreed Professional Fee, and calculated `balance_fee` (`max(0, (total_billed > 0 ? total_billed : total_agreed_fee) - total_paid)`).
  - 4 management tabs: **Hearing History** (sequential appearances & judicial orders), **Documents**, **Fees & Billing** (invoices, payments, and case out-of-pocket expenses), and **Tasks**.

### 4.4 Court Hearing & Cause List Management (`HearingController`, `Hearing`)
- **Cause List Tabs:** Filterable view modes on `/hearings`:
  - `today`: All hearings on `Carbon::today()`.
  - `upcoming` (default): `hearing_date >= today` with status `scheduled`.
  - `past`: `hearing_date < today` (sorted newest first).
  - `all`: Complete historical and future log.
- **Search & Date Range Filters:** Search across `purpose`, `court_room`, `judge_name`, and parent case's `case_number`, `case_title`, or `registration_number`; filter by `date_from` and `date_to`.
- **Hearing Record Fields:** Linked case, hearing date, hearing time, court room/bench (auto-prefilled from case when opened via `?case_id=`), presiding judge (auto-prefilled), appearing counsel (`attended_by`, defaults to logged-in user), purpose of listing, proceedings summary, judicial orders passed, next hearing date, next hearing purpose, and status (`scheduled`, `adjourned`, `passed_over`, `concluded`, `cancelled`).
- **Automatic Case Next-Hearing Synchronization:** `Hearing::booted()` `saved` hook (plus `HearingController::destroy`) automatically updates `cases.next_hearing_date`:
  - If `next_hearing_date` is provided on the hearing, sets the parent case's `next_hearing_date` to that date.
  - Otherwise, recalculates the earliest future `scheduled` hearing for that case (or `null` if none remain).

### 4.5 Task & Deadline Management (`TaskController`, `Task`)
- **Task Attributes:** Title, description/instructions, optional `case_id`, optional `client_id` (auto-inherited from selected case if omitted), `assigned_to` (defaults to current user, selectable from active users), `due_date`, `due_time`, `reminder_at` (validated in controller/model), priority (`low`, `medium`, `high`, `urgent`), status (`pending`, `in_progress`, `completed`, `cancelled`), and `completed_at` timestamp.
- **Smart Default Listing & Sorting:** Defaults to showing only open tasks (`pending` and `in_progress`) unless `?all` or a specific `status` filter is passed; sorts incomplete tasks before completed tasks (`CASE WHEN status = 'completed' THEN 1 ELSE 0 END`), then ascending by `due_date`.
- **One-Click Toggle & Overdue Detection:** `PATCH /tasks/{task}/toggle` flips between `completed` (stamping `completed_at = now()`) and `pending` (clearing `completed_at`). `Task::isOverdue()` flags non-completed tasks past `due_date`.

### 4.6 Document Management (`DocumentController`, `Document`)
- **Categorized Legal Repository:** Supports 9 legal document categories: `pleading`, `petition`, `evidence`, `court_order`, `vakalatnama`, `client_kyc`, `agreement`, `affidavit`, `misc`.
- **Validated File Uploads:** Accepts files up to **25 MB** (`max:25600`) across `pdf, doc, docx, xls, xlsx, csv, jpg, jpeg, png, webp, txt, zip`; stores files on Laravel's `public` disk under `legal_documents/`.
- **Metadata & Confidentiality Flag:** Records original filename, byte size (with `formatted_size` B/KB/MB accessor), lowercase extension (with Bootstrap icon mapping `getIconAttribute()`), uploader user ID, description, optional case/client links (auto-deriving `client_id` from `case_id` if omitted), and `is_confidential` boolean.
- **In-Browser Preview & Secure Download:**
  - `preview`: Serves file inline (`Content-Disposition: inline`) with detected MIME type so PDFs and images open directly in browser tabs.
  - `download`: Streams download using the original filename (`Storage::disk('public')->download()`).
  - `destroy`: Deletes both physical file from `public` disk and database row, recording an `ActivityLog` entry.

### 4.7 Fees & Invoicing (`InvoiceController`, `Invoice`)
- **Auto-Numbering:** `Invoice::generateInvoiceNumber()` generates sequential annual numbers (`INV-YYYY-XXXX`, scanning `withTrashed()`).
- **Fee Categories:** `professional_fee`, `consultation`, `retainer`, `drafting`, `appearance`, `court_fee`, `misc`.
- **Live & Server-Side Calculation:**
  - Client-side JavaScript (`invoices/create.blade.php`) previews net total in real time; server-side (`InvoiceController::store`/`update`) enforces:
    $$\text{tax\_amount} = \text{round}\left(\frac{\text{subtotal} \times \text{tax\_percentage}}{100},\ 2\right)$$
    $$\text{total\_amount} = \max\left(0,\ \text{round}(\text{subtotal} + \text{tax\_amount} - \text{discount\_amount},\ 2)\right)$$
- **Automatic Balance & Status Lifecycle:** `Invoice::recalculateBalances()` sums all `completed` payments linked to the invoice, computes `balance_amount = max(0, total_amount - paid_amount)`, and updates `status` quietly to `unpaid`, `partially_paid`, or `paid`.
- **Summary Totals & Printable Letterhead View:** Index displays aggregate `Total Invoiced`, `Total Collected`, and `Total Outstanding` (excluding `cancelled` invoices). `invoices.show` renders a print/PDF-ready invoice with firm letterhead, Bar enrollment number, client GSTIN/Tax ID, line description, tax/discount breakdown, applied payments table, and authorized signatory block.

### 4.8 Payments & Money Receipts (`PaymentController`, `Payment`)
- **Auto-Numbered Official Receipts:** `Payment::generateReceiptNumber()` generates `REC-YYYY-XXXX`.
- **Payment Methods (Indian & Standard):** `cash`, `upi` (UPI/QR), `bank_transfer` (NEFT/RTGS/IMPS), `cheque`, `demand_draft` (DD), `card`, `online`. Dynamic UI conditionally reveals Cheque/DD Number and Cheque/DD Date fields when `cheque` or `demand_draft` is selected.
- **Advance, Partial & Invoice-Linked Payments:** Can be recorded against a specific `invoice_id` (JavaScript auto-fills remaining `balance_amount`, and backend auto-inherits `case_id` from the invoice) or recorded as an unlinked advance/retainer against a client/case.
- **Duplicate Submission Protection & Transactional Integrity:**
  - Every payment form generates a 32-character `idempotency_key` (`Str::random(32)`), enforced with a `unique` DB constraint and pre-insert lookup—re-submitting the same form redirects cleanly to the existing receipt without double-charging.
  - Submit button disables client-side on click (`this.disabled=true; this.form.submit();`).
  - Creation and deletion run inside `DB::beginTransaction()`, and `Payment::booted()` triggers `$payment->invoice->recalculateBalances()` on `saved` and `deleted` events.
- **Printable Money Receipt (`payments.receipt`):** Firm letterhead, official receipt number, received amount highlight, payment method & UTR/cheque/bank details, linked invoice summary (Total / Paid / Remaining Balance), receiver staff name, and customizable footer note.

### 4.9 Expense Management (`ExpenseController`, `Expense`)
- **Auto-Numbering:** `Expense::generateExpenseNumber()` generates `EXP-YYYY-XXXX`.
- **Legal Expense Categories (8):** `court_fees` (Court Fees & Judicial Stamps), `travel` (Travel & Outstation Conveyance), `filing_stamp` (Filing, Stamp Duty & Notarization), `printing_photocopy` (Documentation, Printing & Photocopy), `clerkage` (Clerkage & Typing Charges), `advocate_commission` (Advocate Commission / Inspection), `process_server` (Process Server / Speed Post / Courier), `miscellaneous`.
- **Fields & Billable Flag:** Supports optional `case_id` (or general office expense), `amount`, `expense_date`, `payment_method` (`cash`, `upi`, `bank_transfer`, `card`, `cheque`), `vendor_or_payee`, `is_billable` (Billable to Client vs Firm expense), `notes`, and optional `receipt_file` upload (`pdf, jpg, jpeg, png`, max 10 MB, stored under `expense_receipts/`).
- **Filtering & Totals:** Filter by category, case, billable status, and date range (`date_from` / `date_to`), showing live `Total Expenses` and `Billable Total` for the filtered query.

### 4.10 Practice Calendar & Appointments (`CalendarController`, `AppointmentController`, `Appointment`)
- **Unified Monthly Grid (`/calendar`):** Renders a 7-column Sun–Sat calendar grid with previous/next month and `Today` navigation, aggregating three distinct event types by date:
  - **Court Hearings** (red badge, hammer icon, links directly to `cases.show`)
  - **Task Deadlines** (yellow badge when pending, green badge when completed, links to filtered `tasks.index`)
  - **Client Appointments** (blue badge, displays time and client/visitor name)
- **Appointment Scheduling Modal:** Creates `Appointment` records with `title`, `appointment_date`, `start_time`, `end_time`, `type` (`consultation`, `case_discussion`, `court_prep`, `general_meeting`), `location` (default `"Law Chamber / Office"`), `client_name` (for walk-ins/new visitors), and `notes`, logging `appointment_scheduled` to `activity_logs`. Controller also supports `PUT /appointments/{appointment}` (with status `scheduled`, `completed`, `rescheduled`, `cancelled`) and `DELETE /appointments/{appointment}`.

### 4.11 Case Precedents & Judgment Research (`PrecedentController`, `AwsJudgmentSyncService`, `LegalPrecedent`)
- **Zero-Auth Public AWS Open Data Integration:** Connects directly via HTTPS to two public AWS Registry of Open Data S3 buckets (`ap-south-1`, CC-BY-4.0 license, no AWS credentials needed):
  - Supreme Court of India (`indian-supreme-court-judgments.s3.ap-south-1.amazonaws.com`)
  - Indian High Courts (`indian-high-court-judgments.s3.ap-south-1.amazonaws.com`) covering **25 State High Courts** (Delhi, Bombay, Madras, Calcutta, Allahabad, Karnataka, Kerala, Gujarat, Rajasthan, Punjab & Haryana, Madhya Pradesh, Patna, Orissa, Telangana, Andhra Pradesh, Gauhati, Jharkhand, Chhattisgarh, Himachal Pradesh, J&K, Uttarakhand, Tripura, Manipur, Meghalaya, Sikkim).
- **Concurrent Bench Discovery & Syncing:**
  - Automatically discovers sub-benches under each High Court via S3 `delimiter=/` prefixes (prioritizing principal benches such as `asghccis`, `main`, `pb`, `db`).
  - Uses `Http::pool()` to fetch metadata JSON files in concurrent batches of 20.
  - Parses HTML payloads (`raw_html`) via regex/HTML-entity decoding to extract `case_title`, `citation` (eSCR + neutral citation `nc_display`), `case_number`, `cnr_number`, `decision_date`, `judges` (Coram), `disposal_nature`, `bench_strength`, `issue_summary` (Issue for Consideration / Headnotes), and derives standardized `case_type` (`Criminal Appeal`, `Civil Appeal`, `Writ Petition`, `Bail Application`, `Criminal Petition`, `Criminal Revision`, `Special Leave Petition (SLP)`, `Matrimonial / Family`, `Arbitration`, `Contempt Petition`, `Civil First/Second Appeal`, `General / Miscellaneous`).
  - Supports sync filtering by `court_code`, `year` (1950–2026 in validation; 2015–2025 in UI modal), `limit` (5–50), optional `case_type`, and `keyword`, with automatic fallback to indexing latest candidates if strict keyword matching returns 0 hits.
  - Upserts into `legal_precedents` keyed by unique `s3_path`.
- **Search, Bookmarking & Inline PDF Reader:**
  - Local search across `case_title`, `issue_summary`, `case_number`, `citation`, `judges`, and `cnr_number`, plus filters for State/Court, Case Type, Year, Disposal Outcome (`Allowed`, `Disposed`, `Dismissed`), Judge name, and Bookmarked Only (`is_bookmarked` toggle via `PATCH /precedents/{precedent}/bookmark`).
  - `precedents.show` displays full judgment particulars and headnotes alongside an embedded `<iframe>` PDF reader served via `precedents.pdf` (`GET /precedents/{precedent}/pdf`), which proxies the official PDF from S3.

### 4.12 Reports & Exports (`ReportController`)
See **Section 5** for full details of all 7 reports, filters, and print/CSV exports.

### 4.13 Firm, Chamber & Account Settings (`SettingController`, `Setting`)
- **Cached Key-Value Configuration Store:** `Setting::get()` caches all settings under `app_settings` (TTL 3,600s) and `Setting::set()` automatically invalidates the cache on save.
- **Firm & Billing Configuration (`POST /settings/firm`):**
  - Advocate Full Name, Chamber/Law Firm Name, Bar Council Enrollment Number (e.g., `D/2841/2012`), Office Phone, Official Email, Website, Office Address, City, State, Postal Code.
  - Currency Symbol (default `₹`), Currency Code (default `INR`), Invoice Prefix (`INV`), Receipt Prefix (`REC`), Invoice & Receipt Footer Note, and Firm Logo upload (`png, jpg, jpeg, svg`, max 2 MB, stored in `public/firm_branding`).
- **Personal Profile (`POST /settings/profile`):** Updates logged-in user's `name`, `email` (unique check excluding self), `phone`, and `designation`.
- **Password Change (`POST /settings/password`):** Verifies `current_password`, enforces `min:8` and confirmation, hashes with `Hash::make()`, and logs `password_changed`.

---

## 5. Dashboards, Analytics, Reports & Exports

### Dashboard Analytics (`DashboardController`)
- **Real-time Counts:** Total cases, active cases, pending cases, disposed cases, total clients, today's hearings, and 7-day upcoming hearings.
- **Financial KPIs:** Current month collections, current month expenses, net monthly income, and total pending receivable balance across unpaid/partially paid invoices.
- **6-Month Financial Trend Table:** Month-by-month collections, expenses, and net practice profit for the last 6 months.
- **Category Breakdown Query:** Top 5 case categories by active case count (`$categoryBreakdown` prepared in `DashboardController`).

### Reports Hub (`ReportController`, `/reports`)
Every report supports on-screen filtering, **Print / Save PDF** (`window.print()` with `@media print` formatting that strips navigation/buttons), and **Export Excel (CSV)** (`?export=excel` streaming UTF-8 CSV via `fputcsv`):

1. **Cases Register Report (`/reports/cases`)**
   - *Filters:* Status, Category ID, Filing Date Range (`date_from`, `date_to`).
   - *CSV Columns:* Case Number, Title, Client, Category, Court, Registration No, CNR, Filing Date, Status, Next Hearing Date, Agreed Fee.
2. **Clients Directory Report (`/reports/clients`)**
   - *Filters:* Client Type, Status.
   - *CSV Columns:* Client Code, Name, Type, Phone, Email, Company, City, Total Cases, Status.
3. **Court Hearings Report (`/reports/hearings`)**
   - *Filters:* Hearing Status, Hearing Date Range (`date_from`, `date_to`).
   - *CSV Columns:* Hearing Date, Time, Case Number, Case Title, Client, Court Room, Purpose, Status, Next Date.
4. **Fee Collections Report (`/reports/collections`)**
   - *Filters:* Payment Method, Payment Date Range (`date_from`, `date_to`).
   - *Summary:* Displays aggregate `Total Collected` (for `completed` payments) alongside filtered receipt rows.
   - *CSV Columns:* Receipt Number, Date, Client, Case Number, Payment Method, Reference No, Amount, Status.
5. **Pending Payments & Dues Report (`/reports/pending-payments`)**
   - *Filters:* Optional `client_id`. Lists all `unpaid` and `partially_paid` invoices ordered by `due_date`.
   - *Summary:* Aggregate `Total Pending` receivable balance.
   - *CSV Columns:* Invoice No, Client, Case Number, Invoice Date, Due Date, Total Amount, Paid Amount, Balance Due, Status.
6. **Expenses Report (`/reports/expenses`)**
   - *Filters:* Category, Expense Date Range (`date_from`, `date_to`).
   - *Summary:* Aggregate `Total Expenses`.
   - *CSV Columns:* Expense No, Date, Category, Case Number, Vendor / Payee, Payment Method, Amount, Billable to Client (`Yes`/`No`).
7. **Monthly Income & Net Profit Report (`/reports/profit`)**
   - *Filters:* Year selector (current year back 5 years).
   - *Metrics:* Summary cards for Annual Gross Collections, Annual Practice Expenses, and Net Annual Practice Profit, plus a 12-month Jan–Dec comparison table and annual footer totals.
   - *CSV Columns:* Month, Fee Collections (Income), Practice Expenses, Net Profit / Loss.

### Printable Documents
- **Fee Invoice (`invoices.show`)**: Printable letterhead invoice with tax/discount breakdown and applied payment history.
- **Official Money Receipt (`payments.receipt`)**: Printable letterhead money receipt with UTR/cheque/bank details and remaining invoice balance strip.

---

## 6. Indian Business & Compliance Features

Verified directly in migrations, seeders, controllers, services, and Blade templates:

- **Currency & Numbering Defaults:** Default currency symbol `₹` (`INR`) configurable via Settings; seeded Delhi chamber defaults (`+91` phone numbers, PIN codes, Indian state/city fields).
- **Bar Council Enrollment Identification:** Settings stores `enrollment_number` (e.g., `D/2841/2012`), which prints directly on Fee Invoice and Money Receipt letterheads.
- **Client PAN / GSTIN Tracking:** `clients.tax_id` (labeled *"PAN / GST / Tax ID Number"* on registration and *"Tax ID / GSTIN"* on printable invoices) supports corporate/GST-registered clients (e.g., `07AABCA1234D1Z5`).
- **Invoice Tax / GST Percentage:** `invoices.tax_percentage` (labeled *"Tax / GST (%)"*) and `tax_amount` calculate single-rate tax on legal fee invoices (tested with 18% GST in `ThrumbleLegalTest.php`).
- **Indian Payment Modes:** Payments support `UPI / QR Payment`, `Bank Transfer (NEFT / RTGS / IMPS)`, `Cheque` (with cheque number, cheque date, bank name), `Demand Draft (DD)`, `Cash`, `Debit / Credit Card`, and `Online Portal`, plus UTR/Reference tracking.
- **Indian Court & Litigation Terminology:**
  - Court types: `Supreme`, `High`, `District`, `Sessions`, `Magistrate`, `Family`, `Tribunal` (e.g., NCLT, Consumer Commission), `Special`.
  - Case metadata: 16-character **CNR Number**, Court Suit/Registration Number (e.g., `CS(OS) 412/2026`, `IB-782(ND)/2026`, `HMA 219/2026`), **Acts & Sections** (`BNS`, `IPC`, `NI Act Sec 138`, `CPC Order 39`, `IBC Sec 9`, `Hindu Marriage Act`), Plaintiff/Petitioner vs. Defendant/Respondent, and Opposite Party Advocate.
  - Document & expense categories: `Vakalatnama / Memo of Appearance`, `Affidavit`, `Client KYC / Power of Attorney`, `Court Fees & Judicial Stamps`, `Filing, Stamp Duty & Notarization`, `Clerkage & Typing Charges`, `Advocate Commission / Inspection`, `Process Server / Speed Post / Courier`.
- **Indian Judiciary Open Data Integration:** Direct judgment metadata & PDF synchronization from AWS Open Data buckets for the **Supreme Court of India** and **25 Indian State High Courts**, parsing eSCR citations, Neutral Citations (`nc_display`), CNR numbers, and Coram details.
- **Not Present in Code:** There is no CGST/SGST/IGST split, HSN/SAC master, TDS deduction tracking, e-Invoice/IRN API, WhatsApp/SMS gateway integration, or authenticated eCourts filing/API integration.

---

## 7. Data Model & Core Entities

All 15 Eloquent models and their primary tables/relationships:

| Model | Table | Key Columns & Features | Primary Relationships |
|---|---|---|---|
| `User` | `users` | `name`, `email`, `password`, `role`, `phone`, `designation`, `avatar`, `status` | `hasMany(Task)`, `hasMany(Payment)` |
| `Setting` | `settings` | `key` (unique), `value`, `group`; cached via `Cache::remember('app_settings', 3600)` | Standalone key-value store |
| `Client` | `clients` | `client_code` (`CLI-YYYY-XXXX`), `client_type`, `phone`, `tax_id`, `status`; `SoftDeletes` | `hasMany(LegalCase, Invoice, Payment, Document, Task, Appointment)` |
| `Court` | `courts` | `name`, `court_type`, `bench_or_room`, `city`, `state`, `is_active` | `hasMany(LegalCase)` |
| `CaseCategory` | `case_categories` | `name` (unique), `code`, `color` | `hasMany(LegalCase)` |
| `LegalCase` | `cases` | `case_number` (`TL-YYYY-XXXX`), `registration_number`, `cnr_number`, `status`, `stage`, `priority`, `total_agreed_fee`, `next_hearing_date`, `act_sections`; `SoftDeletes` | `belongsTo(Client, CaseCategory, Court)`; `hasMany(Hearing, Document, Task, Invoice, Payment, Expense, Appointment)`; `hasOne(nextHearing)` |
| `Hearing` | `hearings` | `hearing_date`, `hearing_time`, `court_room`, `judge_name`, `purpose`, `summary_of_proceedings`, `order_details`, `next_hearing_date`, `status`; `saved` hook syncs `cases.next_hearing_date` | `belongsTo(LegalCase)` |
| `Task` | `tasks` | `title`, `due_date`, `due_time`, `priority`, `status`, `reminder_at`, `completed_at` | `belongsTo(LegalCase, Client, User)` |
| `Document` | `documents` | `title`, `file_name`, `file_path`, `file_size`, `file_extension`, `category`, `is_confidential` | `belongsTo(LegalCase, Client, User)` |
| `Invoice` | `invoices` | `invoice_number` (`INV-YYYY-XXXX`), `fee_type`, `subtotal`, `tax_percentage`, `tax_amount`, `discount_amount`, `total_amount`, `paid_amount`, `balance_amount`, `status`; `SoftDeletes` | `belongsTo(Client, LegalCase, User)`; `hasMany(Payment)` |
| `Payment` | `payments` | `payment_number` (`REC-YYYY-XXXX`), `amount`, `payment_date`, `payment_method`, `transaction_reference`, `cheque_number`, `cheque_date`, `bank_name`, `status`, `idempotency_key` (unique); `saved`/`deleted` hooks recalculate invoice | `belongsTo(Client, Invoice, LegalCase, User)` |
| `Expense` | `expenses` | `expense_number` (`EXP-YYYY-XXXX`), `category`, `amount`, `expense_date`, `payment_method`, `vendor_or_payee`, `receipt_file`, `is_billable`, `invoice_id` | `belongsTo(LegalCase, Invoice, User)` |
| `Appointment` | `appointments` | `client_name`, `title`, `appointment_date`, `start_time`, `end_time`, `location`, `type`, `status` | `belongsTo(Client, LegalCase, User)` |
| `ActivityLog` | `activity_logs` | `user_id`, `subject_type`, `subject_id`, `action`, `description`, `properties` (JSON), `ip_address` | `belongsTo(User)` |
| `LegalPrecedent` | `legal_precedents` | `source`, `court_code`, `court_name`, `state`, `case_title`, `citation`, `case_number`, `case_type`, `cnr_number`, `decision_date`, `year`, `judges`, `disposal_nature`, `bench_strength`, `issue_summary`, `s3_path` (unique), `pdf_url`, `is_bookmarked` | Standalone research index |

---

## 8. APIs, Automation & Integrations

- **REST API Endpoints:** None. There is no `routes/api.php`, no Sanctum/Passport token auth, and no JSON API endpoints (only `bootstrap/app.php` includes Laravel's default `shouldRenderJsonWhen` for `api/*` paths, and `routes/web.php` serves all 79 server-rendered Blade/redirect/CSV/PDF routes).
- **External Integrations:**
  - **AWS Open Data Registry (Judgment Archive):** `App\Services\AwsJudgmentSyncService` connects over unauthenticated HTTPS to `indian-supreme-court-judgments.s3.ap-south-1.amazonaws.com` and `indian-high-court-judgments.s3.ap-south-1.amazonaws.com`, fetching S3 XML object lists, downloading JSON metadata via `Http::pool()`, parsing HTML judgment summaries, and proxying judgment PDFs via `PrecedentController::pdf()`.
- **Artisan Console Commands:**
  - `php artisan precedents:sync {--court=supreme_court} {--year=2025} {--limit=25} {--type=} {--keyword=}` (`App\Console\Commands\SyncPrecedentsCommand`) — CLI wrapper around `AwsJudgmentSyncService::sync()` for batch/scheduled indexing of SC or State High Court judgments.
- **Scheduled Tasks, Queues & Notifications:** No `Schedule` entries are registered in `routes/console.php`, and no custom `Jobs`, `Mail`, or `Notification` classes exist in `app/`.
- **Multi-Branch / Multi-Tenant Capabilities:** **None.** Designed strictly as a single-chamber / single-firm deployment (`todo.txt` explicitly excludes multi-branch/multi-office functionality).
- **Audit Trail:** `ActivityLog::record()` automatically logs `login`, `logout`, client CRUD, case creation/edits/status changes, hearing scheduling/updates, task creation, document uploads/deletions, invoice creation/deletion, payment receipts/deletions, expense creation, appointment scheduling, firm settings updates, profile edits, and password changes with `user_id`, polymorphic subject, and `ip_address`.

---

## 9. Deployment & Hosting Readiness

### Compatibility with Thrumble's Managed Setup
- **Zero-Node Runtime Footprint:** Bootstrap 5.3.3 and Bootstrap Icons 1.11.3 are pre-vendored in `public/vendor/`, meaning production deployment only requires PHP `^8.3`, Composer dependencies (`composer install`), `.env` configuration, database migration/seeding, and `php artisan storage:link`—no `npm run build` step is needed to render the UI.
- **Database Portability:** `.env.example` defaults to `DB_CONNECTION=sqlite` (`database/database.sqlite` supported out of the box), while `README.md` / `INSTALLATION.md` document MySQL/MariaDB setup. Uses standard Eloquent/Query Builder queries (note: `TaskController::index` uses standard ANSI SQL `CASE WHEN status = 'completed' THEN 1 ELSE 0 END` and `DashboardController` uses `COALESCE(...)`, compatible with both MySQL and SQLite).
- **Demo Seeder & Tests:**
  - `DatabaseSeeder` provisions 2 users (`advocate@thrumble.legal` / `password` and `meera@thrumble.legal` / `password`), 15 default firm settings, 6 Delhi courts, 7 case categories, 5 realistic Indian clients, 5 cases (including today's hearings), 5 hearings, 3 tasks, 3 invoices (paid, partially paid, unpaid), 2 payments, 2 expenses, 1 appointment, and 2 activity logs.
  - `tests/Feature/ThrumbleLegalTest.php` includes 6 feature tests covering auth redirects, dashboard rendering, client CRUD, case + hearing next-date sync, invoice GST + payment idempotency + balance recalculation, and all module/report/CSV routes. *(Note: `vendor/` is not installed in the scanned workspace, so automated test execution was not run in this environment.)*

### Honest Implementation Notes & Known Gaps
1. **No Enforced RBAC / Staff User Management:** `users.role` (`admin`, `advocate`, `paralegal`, `staff`) and `User::isAdmin()` exist in code, but no middleware or policies restrict routes by role, and there is no UI to add, edit, or deactivate staff accounts.
2. **Hardcoded Document Number Prefixes & Unused Logo on Print Views:** `SettingController` lets admins save `invoice_prefix`, `receipt_prefix`, and upload `firm_logo`, but `Invoice::generateInvoiceNumber()` and `Payment::generateReceiptNumber()` hardcode `INV-` and `REC-`, and the printable Invoice and Money Receipt Blade views display text letterhead without rendering the uploaded `firm_logo` image.
3. **Partial Expense-to-Invoice & Appointment UI Wiring:** `expenses.invoice_id` exists in the database/model for linking billable expenses to invoices, but is not exposed in `ExpenseController` or invoice creation. On `/calendar`, the `New Appointment` modal captures `client_name` as free text rather than offering `client_id` / `case_id` selectors, and `appointments.update` / `appointments.destroy` have no edit/delete UI controls in `calendar/index.blade.php`.
4. **No Automated Task Reminders or Court/Category Admin UI:** `tasks.reminder_at` is persisted in the DB/controller, but has no input field on `tasks/create.blade.php` and no background scheduler/email/SMS reminder dispatcher. `Court` and `CaseCategory` records are seeded via `DatabaseSeeder` with no in-app CRUD screens.
5. **Invoice Line Items & Cancellation:** Invoices are single-line fee records (`title` + `fee_type` + `subtotal`) rather than multi-line item tables, and while `cancelled` is listed in the `invoices` migration comment, the UI/controller only sets `unpaid`, `partially_paid`, or `paid`.
6. **Public Storage Visibility for Legal Documents:** Uploaded case/client documents and expense receipts are stored on the `public` filesystem disk (`storage/app/public/legal_documents` and `case_documents`) rather than a private disk, even when `is_confidential` is checked; downloads and previews route through authenticated controller actions, though `storage:link` exposes the `public` disk directory if guessed directly.
