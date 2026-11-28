# thrumble.legal – Advocate / Law Firm Management System

thrumble.legal is a production-ready legal practice management system built with **Laravel 13**, **MySQL**, **Bootstrap 5**, **HTML**, **CSS**, and **JavaScript**.

> **Important Notice:** thrumble.legal is a legal practice management tool, not a court filing or e-filing platform. It does not claim integration with Indian courts or eCourts.

---

## Core Modules

1. **Dashboard**: Real-time summary of active cases, pending cases, today's court hearings, upcoming 7-day hearings, pending payments, recent activity logs, and a 6-month financial performance table.
2. **Client Management**: Full CRUD for individual, corporate, organizational, and government clients with notes, case history, invoices, payment history, and documents.
3. **Case Management**: Internal unique file numbers (`TL-YYYY-XXXX`), court & category classification, CNR/registration numbers, plaintiff/defendant/opposite counsel details, presiding judge, status transitions, and attachments.
4. **Hearing Management**: Daily cause list (`Today`, `Upcoming`, `All`, `Past`), hearing purpose, proceedings summary, judicial orders, and automatic syncing of the case's next hearing date.
5. **Task Management**: Case-linked or general tasks, due dates, priority levels (`low`, `medium`, `high`, `urgent`), completion toggling, and staff assignment.
6. **Document Management**: Upload, categorize, preview in-browser, download, and delete legal documents (`pleading`, `petition`, `evidence`, `court_order`, `vakalatnama`, `client_kyc`, `agreement`, `affidavit`).
7. **Fees & Payments**: Professional fee invoices with tax/discount calculation, partial & advance payments, idempotency-key duplicate payment protection, database-transactional balance recalculation, and printable official money receipts.
8. **Expense Management**: Track court fees, travel, filing stamps, printing, clerkage, and client-billable expenses with receipt attachments.
9. **Calendar & Appointments**: Monthly calendar grid showing court hearings, task deadlines, and client consultations/appointments.
10. **Reports**: Cases, Clients, Hearings, Fee Collections, Pending Payments, Expenses, and Monthly Income & Net Profit reports with **Print / Save PDF** and **Excel (CSV)** export.
11. **Settings**: Law firm letterhead, Bar Council enrollment number, office address, logo upload, currency symbol, invoice/receipt prefixes, personal profile, and password change.

---

## Installation Guide

### Prerequisites
- PHP >= 8.2 (tested on PHP 8.4)
- Composer
- MySQL / MariaDB

### Setup Steps

1. **Configure Environment**
   Copy `.env.example` to `.env` (already configured for local XAMPP MySQL in this workspace):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=thrumble_legal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Install Dependencies**
   ```sh
   composer install
   ```

3. **Create Database**
   Create the MySQL database `thrumble_legal` (`utf8mb4_unicode_ci`).

4. **Run Migrations & Seed Demo Data**
   ```sh
   php artisan migrate:fresh --seed
   ```

5. **Link Public Storage**
   ```sh
   php artisan storage:link
   ```

6. **Start the Application**
   ```sh
   php artisan serve
   ```
   Or access via XAMPP Apache at `http://localhost/advocate/public`.

---

## Default Demo Credentials

- **Email:** `advocate@thrumble.legal`
- **Password:** `password`

---

## Credits

- **Developer Credits:** [Attrix Technologies](https://www.attrixtech.com)
- **Marketing Credits:** [Infusionn Pvt. Ltd.](https://www.infusionn.in)
