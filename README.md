# thrumble.legal – Advocate & Law Firm Management System

A clean, modern, and production-ready **Advocate & Law Firm Practice Management System** built with **Laravel 13**, **MySQL**, **Bootstrap 5**, **HTML**, **CSS**, and **JavaScript**.

> **Note:** thrumble.legal is a legal practice management tool designed for chambers and law offices—it is not a court filing or e-filing platform and does not claim integration with Indian courts or eCourts.

---

## Features & Modules

- **Dashboard**: Real-time overview of active cases, today's court hearings, upcoming 7-day hearings, overdue/pending invoices, pending tasks, recent activity logs, and a 6-month financial performance summary.
- **Client Management**: Full CRUD for Individual, Corporate, Organization, and Government clients with auto-generated client codes (`CLI-YYYY-XXXX`), search/filtering, soft deletes, and a tabbed client profile (cases, invoices, payment history, and documents).
- **Case Management**: End-to-end litigation tracking with unique internal file numbers (`TL-YYYY-XXXX`), court & category classification, registration & CNR numbers, plaintiff/defendant/opposite counsel details, presiding judge, status & stage transitions, and attachments.
- **Hearing Management**: Daily cause list (`Today`, `Upcoming`, `All`, `Past`), hearing purpose, proceedings summary, judicial orders, and automatic syncing of each case's next hearing date.
- **Task Management**: Case-linked and general tasks with due dates, priority levels (`low`, `medium`, `high`, `urgent`), staff assignment, and one-click completion toggling.
- **Document Management**: Categorized legal document repository (`pleading`, `petition`, `evidence`, `court_order`, `vakalatnama`, `client_kyc`, `agreement`, `affidavit`, `misc`) with file validation, in-browser preview, and secure download.
- **Fees, Invoices & Payments**:
  - Fee invoicing with tax/discount calculation and printable invoice views.
  - Partial & advance payments with `idempotency_key` duplicate-submission protection and database-transactional balance recalculation.
  - Printable official money receipts with firm letterhead.
- **Expense Management**: Track court fees, travel, filing stamps, printing/photocopy, clerkage, and client-billable expenses with optional receipt uploads.
- **Calendar & Appointments**: Monthly calendar view combining court hearings, task deadlines, and client consultations/appointments.
- **Reports & Exports**: Cases, Clients, Hearings, Fee Collections, Pending Payments, Expenses, and Monthly Income & Net Profit reports with **Print / Save PDF** and **Excel (CSV)** export.
- **Settings & Security**: Law firm profile, Bar Council enrollment number, office address, logo upload, currency & invoice/receipt prefixes, personal profile, password update, CSRF protection, and activity logging.

---

## Tech Stack

- **Backend**: PHP 8.2+ / Laravel 13
- **Database**: MySQL / MariaDB
- **Frontend**: Bootstrap 5, Bootstrap Icons, Blade Templates, Vanilla JavaScript
- **Testing**: PHPUnit Feature Tests

---

## Installation

### Prerequisites
- PHP `>= 8.2`
- Composer
- MySQL or MariaDB

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url> thrumble-legal
   cd thrumble-legal
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=thrumble_legal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create database, run migrations & seed demo data**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```
   Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

---

## Default Demo Credentials

- **Email:** `advocate@thrumble.legal`
- **Password:** `password`

---

## Running Tests

```bash
php artisan test tests/Feature/ThrumbleLegalTest.php
```

---

## Credits

- **Developer Credits:** [Attrix Technologies](https://www.attrixtech.com)
- **Marketing Credits:** [Infusionn Pvt. Ltd.](https://www.infusionn.in)
