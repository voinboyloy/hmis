# Hospital Management Information System (HMIS) — Project Book

Repository: https://github.com/voinboyloy/hmis  
Primary languages: PHP (≈96.9%), Blade (≈3%)

Note: the repository metadata inspected earlier may be incomplete due to paginated responses. To view more repository file changes and diffs, open: https://github.com/voinboyloy/hmis/pull/1/files

---

Table of Contents
- Chapter 1 — Overview & Goals
- Chapter 2 — Architecture & Planning
- Chapter 3 — Installation & Setup
- Chapter 4 — Filament Admin UI Walkthrough
- Chapter 5 — Database Model
- Chapter 6 — Security & Auditing
- Chapter 7 — Extensions & Integrations
- Chapter 8 — Deployment & Maintenance
- Appendices
  - Appendix A: Key Code References
  - Appendix B: Screenshot Checklist
  - Appendix C: Pandoc & PDF Conversion Commands

---

CHAPTER 1 — OVERVIEW & GOALS

Introduction
This project implements an HMIS (Hospital Management Information System) built with Laravel (>= v12) and Filament (admin UI). It provides functionality to manage patients, appointments, encounters (clinical notes & vitals), prescriptions, invoices (billing), financial reports, and system activity logs. The codebase uses several popular packages (Filament, Spatie permissions/activitylog, pxlrbt/filament-excel/PhpSpreadsheet) and contains admin resources, pages, widgets, migrations, seeders, and controllers for printing & exporting.

Purpose
The primary aim is to provide a configurable, extendable admin system to:
- Register/manage patients and staff
- Schedule and manage appointments
- Record clinical encounters (vitals, notes, ICD-10 diagnosis)
- Issue prescriptions
- Create and manage invoices and invoice items
- Generate financial reports and export data (Excel)
- Track system activity (audit trail) for security and compliance
- Provide printable invoices and admin dashboards for operational oversight

Intended audience: developers extending the system, hospital IT staff, and instructors/students preparing documentation or training materials.

Scope
- Features to include: patients, appointments, encounters, prescriptions, invoicing, reports, audit logs.
- Audience: Developers, hospital IT staff, instructors, students.

Key repo references for this chapter:
- app/Filament/Pages/Dashboard.php
- app/Filament/Pages/FinancialReports.php
- app/Models/Patient.php

---

CHAPTER 2 — ARCHITECTURE & PLANNING

High-level architecture
- Web layer: Filament admin UI on Laravel + Livewire
- App layer: PHP (Laravel) + background queue workers for heavy jobs (exports)
- DB layer: Relational DB (MySQL/Postgres) with migrations and seeders
- Storage: local or S3-compatible object store for files and backups

Deployment topologies
- Small clinic: single VM running Nginx + PHP-FPM + MySQL
- Production: Load balancer → multiple app servers → DB primary + replicas → S3 for storage → worker pool

Network & security planning
- DMZ for web servers; DB in private subnet
- TLS termination at LB; only HTTPS to app
- Firewall rules: allow DB access only from app nodes; restrict admin interfaces via IP or VPN

Backups & DR
- Daily DB dumps to object storage (encrypted)
- Periodic file snapshots
- Define RTO & RPO; test restores regularly

Diagram (placeholder)
- Create a visual diagram and include as an image: architecture/network-diagram.png

Relevant packages that influence architecture (in composer.json)
- filament/filament
- spatie/laravel-activitylog
- pxlrbt/filament-excel
- maatwebsite/excel (PhpSpreadsheet)

---

CHAPTER 3 — INSTALLATION & SETUP

Prerequisites
- PHP 8.2+, Composer, Node (optional for assets), Database (MySQL/Postgres), Redis (optional for queues)

Quick local setup
1. git clone https://github.com/voinboyloy/hmis.git
2. cd hmis
3. composer install
4. cp .env.example .env and edit DB/mail settings
5. php artisan key:generate
6. php artisan migrate
7. Place codes.csv into storage/app/ (for ICD codes) before seeding
8. php artisan db:seed
9. php artisan storage:link
10. php artisan serve or configure PHP-FPM + Nginx

Important environment variables to set
- APP_URL, DB_CONNECTION, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- MAIL_* for email delivery
- ACTIVITY_LOGGER_* settings in config/activitylog.php if customizing

Seeder notes
- IcdCodeSeeder (database/seeders/IcdCodeSeeder.php) uses League\Csv to read storage/app/codes.csv and insert ICD codes.
- DatabaseSeeder truncates many tables in dev flow and calls seeders including IcdCodeSeeder.

Terminal & screenshot suggestions
- screenshot-01-terminal-install.png — composer install, migrations & seeding output
- screenshot-02-env-sample.png — sample .env highlighting DB & mail settings

---

CHAPTER 4 — FILAMENT ADMIN UI WALKTHROUGH

Login & Dashboard
- Filament provides the admin UI. Login page and user session management handled by Laravel Fortify.
- Dashboard includes filters and widgets; dashboard filters are defined in app/Filament/Pages/Dashboard.php.
- Widget example: app/Filament/Widgets/StatsOverview.php (uses dashboard filters for date range stats).

Patients
- Full CRUD via Filament Resource. Patient model uses Spatie LogsActivity in this codebase.

Appointments
- Appointments link patients, service, and doctor (user). AppointmentFactory assigns a service randomly for seeded data.

Encounters
- Encounters form includes KeyValue vitals, RichEditor notes, and ICD selection (icd_code_id). Relevant file: app/Filament/Resources/EncounterResource.php.

Prescriptions & Medications
- Prescriptions linked to encounters; medication stock and invoice items tracked.

Invoices & Printing
- Invoices implemented with an infolist-based view (ViewInvoice) that includes print action which opens a printable invoice view (PrintController::printInvoice). Key file: app/Filament/Resources/InvoiceResource/Pages/ViewInvoice.php and app/Http/Controllers/PrintController.php.

Financial Reports & Exports
- Filament Page: app/Filament/Pages/FinancialReports.php
- Export to Excel implemented via pxlrbt/filament-excel + PhpSpreadsheet.

Activity Logs
- Activity log resource pages: app/Filament/Resources/ActivityLogResource.php and pages under it. Logs are stored in activity_log table and include event, properties and a batch_uuid.

Screenshots to include for the book
- screenshot-03-login.png
- screenshot-04-dashboard-full.png
- screenshot-05-patients-list.png
- screenshot-06-appointment-create.png
- screenshot-07-encounter-form.png
- screenshot-09-invoice-view.png
- screenshot-10-invoice-print.png
- screenshot-11-financial-reports.png
- screenshot-13-activity-log-list.png
- screenshot-14-activity-view.png

---

CHAPTER 5 — DATABASE MODEL

Core tables & relationships
- users (staff), patients, appointments, services, encounters, prescriptions, medications, invoices, invoice_items, icd_codes, activity_log, roles & permissions.

Selected migrations found in repo
- database/migrations/2025_10_10_create_icd_codes_table.php
- database/migrations/2025_10_10_170644_add_icd_code_id_to_encounters_table.php
- database/migrations/2025_10_11_040434_create_activity_log_table.php
- Additional migrations to add event and batch_uuid to activity_log

Entity relationship (text)
- User (1) — (N) Appointments
- Patient (1) — (N) Appointments
- Appointment (1) — (1) Encounter (typical)
- Encounter (N) — (1) ICDCode
- Encounter (1) — (N) Prescriptions
- Invoice (1) — (N) InvoiceItems

Sample SQL DDL
```sql
CREATE TABLE icd_codes (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(255) UNIQUE NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

Seeder example (IcdCodeSeeder)
```php
use League\Csv\Reader;

$csv = Reader::createFromPath(storage_path('app/codes.csv'), 'r');

DB::transaction(function () use ($csv) {
    $codes = [];
    foreach ($csv as $record) {
        if (!in_array($record[0], $codes)) {
            DB::table('icd_codes')->insert([
                'code' => $record[0],
                'description' => $record[1],
            ]);
            $codes[] = $record[0];
        }
    }
});
```

ER diagram
- Create an ER diagram (SVG) and include as book/assets/screenshots/architecture/er-diagram.svg.

---

CHAPTER 6 — SECURITY & AUDITING

Authentication & Authorization
- Laravel Fortify for authentication.
- Spatie Laravel Permission for roles & permissions.
- Seeders include RolesAndPermissionsSeeder.

Activity Logging
- Spatie Laravel Activitylog configured in config/activitylog.php.
- Models using LogsActivity: Patient, Encounter, Prescription.

Hardening checklist
- TLS everywhere
- Secure cookies and SameSite settings
- Rate limit login attempts
- Use environment separation (dev vs prod)
- Regular composer audit and dependency updates

Logging & retention
- activity_log retention configurable (delete_records_older_than_days in config/activitylog.php)

Incident response & backup
- Keep backups encrypted and test restore procedures
- Log and monitor abnormal auth or DB actions

---

CHAPTER 7 — EXTENSIONS & INTEGRATIONS

Payments
- Integrate payment gateway (Stripe/PayPal) to settle invoices.
- Keep PCI scope minimal by using hosted checkout flows.

Notifications
- Email: appointment reminders and invoices.
- SMS: optional reminders using Twilio or similar.

Exports & Imports
- Excel export: pxlrbt/filament-excel + PhpSpreadsheet
- CSV import for ICD codes: League\Csv (used in IcdCodeSeeder)

APIs & Mobile
- Add API endpoints with Laravel API resources and authentication via Sanctum/Passport for mobile clients.

---

CHAPTER 8 — DEPLOYMENT & MAINTENANCE

CI/CD
- Run tests (phpunit), static analysis (PHPStan), style checks (Pint), then deploy.
- Use feature branches, PR reviews, protect main branch.

Zero-downtime & backups
- Use blue/green or rolling deploys; run migrations with care; take DB snapshot before major changes.

Monitoring
- Application logs, queue monitoring, uptime checks, Prometheus/Grafana optional.

Maintenance tasks
- schedule php artisan activitylog:clean and DB pruning
- rotate logs and backups regularly

---

APPENDICES

Appendix A — Key Code References
- Dashboard: app/Filament/Pages/Dashboard.php
- Financial Reports: app/Filament/Pages/FinancialReports.php
- Activity Log Resource: app/Filament/Resources/ActivityLogResource.php
- Invoice view: app/Filament/Resources/InvoiceResource/Pages/ViewInvoice.php
- Print controller: app/Http/Controllers/PrintController.php
- Models with activity logging: app/Models/Patient.php, app/Models/Encounter.php, app/Models/Prescription.php
- ICD import seeder: database/seeders/IcdCodeSeeder.php
- Migrations for ICD and Activity Log: database/migrations/*icd* and *activity_log*
- Composer packages: composer.json & composer.lock in repo root

Appendix B — Screenshot Checklist & Filenames
Place screenshots in book/assets/screenshots/ with these suggested names:
- architecture/network-diagram.png
- screenshot-01-terminal-install.png
- screenshot-02-env-sample.png
- screenshot-03-login.png
- screenshot-04-dashboard-full.png
- screenshot-05-patients-list.png
- screenshot-06-appointment-create.png
- screenshot-07-encounter-form.png
- screenshot-08-icd-codes-list.png
- screenshot-09-invoice-view.png
- screenshot-10-invoice-print.png
- screenshot-11-financial-reports.png
- screenshot-12-financial-export-dialog.png
- screenshot-13-activity-log-list.png
- screenshot-14-activity-view.png
- screenshot-15-codes-csv.png

Tips:
- Use full-page captures for pages and cropped images for focused UI elements.
- Terminal captures should show the commands and output (migrate, db:seed).
- Add captions and code references under each image in the chapters.

Appendix C — Pandoc & PDF Conversion Commands
Basic Pandoc command to convert the book folder to a single PDF (requires Pandoc + TeX engine):
pandoc HMIS_Project_Book.md -o HMIS_Project_Book.pdf --from markdown --toc --pdf-engine=xelatex -V geometry:margin=1in

HTML then PDF via wkhtmltopdf:
1) pandoc HMIS_Project_Book.md -s -o HMIS_Project_Book.html --toc
2) wkhtmltopdf --enable-local-file-access HMIS_Project_Book.html HMIS_Project_Book.pdf

Styling:
- Add a CSS or LaTeX template for consistent styling using -c style.css or --template option.

---

SAMPLE CODE SNIPPETS (for inclusion in the book)

IcdCodeSeeder (database/seeders/IcdCodeSeeder.php)
```php
<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class IcdCodeSeeder extends Seeder
{
    public function run(): void
    {
        $csv = Reader::createFromPath(storage_path('app/codes.csv'), 'r');

        DB::transaction(function () use ($csv) {
            $codes = [];
            foreach ($csv as $record) {
                if (!in_array($record[0], $codes)) {
                    DB::table('icd_codes')->insert([
                        'code' => $record[0],
                        'description' => $record[1],
                    ]);
                    $codes[] = $record[0];
                }
            }
        });
    }
}
```

Invoice print controller snippet (app/Http/Controllers/PrintController.php)
```php
<?php
namespace App\Http\Controllers;

use App\Models\Invoice;

class PrintController extends Controller
{
    public function printInvoice(Invoice $record)
    {
        $record->load(['patient', 'items.service', 'items.medication']);

        return view('print.invoice', [
            'invoice' => $record,
        ]);
    }
}
```

---

END OF BOOK
