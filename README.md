# NexusCRM — SME Revenue & WhatsApp Sales Pipeline

A dark-mode SME customer relationship management (CRM) web application built with **Laravel 13**, **MySQL**, and **Tailwind CSS**.

## Key Features
- **Interactive Drag-and-Drop Kanban Pipeline & List Toggle:** Visual 5-stage sales funnel (`New Leads` → `Contacted` → `Quotation Sent` → `Closed Won` / `Closed Lost`) with live RM stage totals.
- **Revenue & Follow-Up Radar:** Real-time KPI command strip tracking Active Pipeline (RM), Closed Won revenue (RM), Win Rate (%), and one-click filtering for overdue follow-ups.
- **Customer 360° Slide-Over Drawer & Smart WhatsApp Outreach:** Timestamped activity timeline, call note scheduler, and one-click pre-filled WhatsApp follow-up templates that auto-log outreach history.
- **Public Lead Capture Widget (`/enquire`) & Auto Round-Robin:** Standalone client enquiry form that automatically distributes inbound leads across active sales reps.

## Local Setup
1. Clone the repository and run `composer install`.
2. Copy `.env.example` to `.env`, configure your MySQL database (`nexus_crm`), and run `php artisan key:generate`.
3. Run `php artisan migrate --seed` and start the server with `php artisan serve`.