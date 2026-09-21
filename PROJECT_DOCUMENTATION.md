# Monti ERP (super_monti) — Complete Documentation

> Work-in-progress portal documenting the **entire project**: architecture, routing, authentication,
> and end-to-end data flow for every module — with emphasis on the HRM Recruitment + Applicant Portal.

Generated: September 2026

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Technology Stack](#2-technology-stack)
3. [System Architecture — The Three Portals](#3-system-architecture--the-three-portals)
4. [Request Lifecycle & How Data Passes](#4-request-lifecycle--how-data-passes)
5. [Routing Architecture](#5-routing-architecture)
6. [Authentication & Authorization](#6-authentication--authorization)
7. [HRM Recruitment Module (Deep Dive)](#7-hrm-recruitment-module-deep-dive)
   - 7.1 Job Postings
   - 7.2 Applications
   - 7.3 Interviews
8. [Application Status State Machine](#8-application-status-state-machine)
9. [Applicant Portal (Deep Dive)](#9-applicant-portal-deep-dive)
   - 9.1 Registration / OTP / Login
   - 9.2 Profile
   - 9.3 Job search & Apply
   - 9.4 Application tracking
10. [Database Schema](#10-database-schema)
11. [Frontend Architecture](#11-frontend-architecture)
12. [Known Issues & Technical Debt](#12-known-issues--technical-debt)

---

## 1. Project Overview

**Monti ERP** is a multi-portal Enterprise Resource Planning system for a textile manufacturer
("Monti Corp"). It is split into several business modules, each with its own area of the app:

| Module | URL Prefix | Route Name Prefix | Purpose |
|---|---|---|---|
| HRM (Human Resources) | `/hrm` | `hrm.*` | Workforce, recruitment, onboarding, attendance, payroll, training |
| IT | `/it` | `it.*` | Users, roles/permissions, support tickets, assets, audit logs |
| CRM | `/crm` | `crm.*` | Leads, interviews, trainees, approvals, customer profiles |
| Applicant Portal | `/applicant` | `applicant.*` | Public candidates: register, profile, job search, apply, track |
| E-Commerce / Client | `/client` | `client.*` | B2B partners (registration status gated) |
| Supplier / Vendor | `(in progress)` | `supplier.*` | Vendor registration (routes/guard not yet wired) |
| SCM / ECO / ORD / Logistics / Warehouse | — | — | Separate operational modules |

This documentation focuses on the **HRM Recruitment** and **Applicant Portal** flows, which are the
most complete and the ones actively worked on, and gives the full architecture picture.

---

## 2. Technology Stack

**Backend (PHP)**
- PHP `^8.2`
- Laravel `^12.0`
- `inertiajs/inertia-laravel ^2.0`
- `laravel/sanctum ^4.0`
- `tightenco/ziggy ^2.0` (server-side route names → JS)
- Dev: Breeze, Pint, Pest, Sail, Pail

**Frontend (JS)**
- Vue `3.4+` (Composition API, `<script setup>`)
- `@inertiajs/vue3 ^2.0` (SPA-style navigation without an API)
- Vite `6.x` + `@vitejs/plugin-vue`
- TypeScript `5.6` (`vue-tsc`)
- Tailwind CSS `v3` (PostCSS), shadcn-vue / reka-ui / Radix Vue, lucide-vue-next, Heroicons
- Ziggy `^2.6.1` (`route()` helper in browser)
- `axios`, `vue3-toastify`, `sweetalert2`, `leaflet` (geofence), `@tanstack/vue-table`, `vee-validate`

**Database / Queue / Session**
- MySQL (`monti_temp`)
- Queue + Session drivers: `database`

---

## 3. System Architecture — The Three Portals

The system supports **three independent authentication "worlds"** gated by separate guards:

| Portal | Guard | Auth Model | Login Area | Looks Like |
|---|---|---|---|---|
| Internal employees | `web` (default) | `App\Models\User` (`users` table) | `/login` | HRM / IT / CRM dashboards |
| Applicants (candidates) | `applicant` | `App\Models\hrm\ApplicantAccount` (`applicant_accounts`) | `/applicant/login` | Applicant portal |
| B2B clients | `client` | `App\Models\Client` (`clients`) | `/client/login` | Client portal |

Each guard has its own session, password broker, and dashboard redirect. This is the key architectural
idea: **one codebase, three logged-in faces.**

The four layout files show it visually — `resources/js/Layouts/AuthenticatedLayout.vue` decides which
sidebar to show based on URL/role:

```
URL starts with /applicant  OR  auth.applicant set   → SidebarApplicant
role === 'IT' OR URL starts with /it                   → SidebarIT
role === 'CRM' OR URL starts with /crm                 → SidebarCRM
otherwise                                               → SidebarHRM
```

---

## 4. Request Lifecycle & How Data Passes

### The "no-API" pattern (Inertia)

This is the single most important thing to understand about data flow. **The app is not a REST API
front-end.** It uses **Inertia.js**:

1. The browser loads the SPA shell once (`resources/views/app.blade.php`).
2. Every navigation is an **Inertia request** (a fetch with `X-Inertia: true`).
3. Laravel renders the request to **JSON with props** (data), NOT full HTML.
4. The Vue page component receives those props and renders them client-side.

```
Browser  ──(click sidebar "Applications")──►  router.get('/hrm/recruitment/applications')
        ──(Inertia XHR, X-Inertia: true)──►  GET /hrm/recruitment/applications
        ──(web.php requires hrm.php)──────►  hrm\ApplicantController@index
        ──(queries DB)────────────────────►  ApplicantApplication::with(['jobPosting','applicantAccount.profile'])...
        ──(transforms into plain array)───►  array of candidate cards + metrics
        ──(Inertia::render('Dashboard/HRM/Applications', { applications, metrics, filters }))
        ──(HTTP 200 + JSON page object)───►  browser swaps in Applications.vue with those props
```

### Two kinds of frontend data fetching

1. **Inertia requests** (`router.get/post/put/delete` from `@inertiajs/vue3`):
   Full page navigations, auto-loaded by `HandleInertiaRequests` middleware which injects shared props:
   - `auth.user` / `auth.applicant` — current logged-in identity
   - `permissions` — per-module permission map
   - `ziggy` — route list so `route('name')` works in the browser
   - `flash` — `{ success, error }` toast messages

2. **Raw axios GET/POST** (JSON "mini-API" endpoints) for modals and inline actions that should not
   reload the page, e.g.:
   - `GET /hrm/recruitment/applications/{id}/profile` — full applicant profile in a modal
   - `POST /hrm/recruitment/applications/{id}/screening` — save screening checklist
   - `GET /hrm/recruitment/interviews/list` — interview list for a table
   - `POST /hrm/recruitment/interviews/{id}/complete` — interview evaluation

### How route names and URLs are generated

- **PHP** generates URLs: `route('hrm.recruitment.applications.index')` → `/hrm/recruitment/applications`.
- **In the browser**, `@routes` in `app.blade.php` dumps `window.Ziggy`, and the `ZiggyVue` plugin
  (`resources/js/app.ts` `.use(ZiggyVue)`) gives every Vue component a global `route()` helper with
  identical syntax.

---

## 5. Routing Architecture

### Registration flow

- `bootstrap/app.php` registers only **`routes/web.php`** as the HTTP entry file (plus `console.php`).
- `routes/web.php` then **requires** the module files at the top (lines ~19–24):

```php
require __DIR__.'/auth.php';
require __DIR__.'/hrm.php';
require __DIR__.'/it.php';
require __DIR__.'/crm.php';
require __DIR__.'/applicant.php';
```

There is no `RouteServiceProvider` — this is the Laravel 11/12 fluent-application style.

### Route file summary

| File | Prefix | Key content |
|---|---|---|
| `web.php` | `/`, `/client`, `/applicant` (guest) | Welcome page, applicant guest auth, client guest/auth, 404 fallback |
| `auth.php` | — | Employee login (email + employee-id), register, password reset, verification, unified logout |
| `hrm.php` | `/hrm` | Dashboard, workforce, **recruitment**, onboarding, attendance, payroll, analytics |
| `it.php` | `/it` | Users, employees, roles/permissions, tickets, knowledge base, assets, logs |
| `crm.php` | `/crm` | Dashboard, leads, interviews, trainees, approvals, customer profiles, investigation |
| `applicant.php` | `/applicant` | Dashboard, profile, jobs, applications, interviews, notifications, account, logout |

> **Note:** The HRM and IT route groups currently have **auth middleware commented out** ("RESTORE
> MIDDLEWARE BEFORE PRODUCTION"). Only CRM (`auth` + `verified` + `role:CRM`) and the applicant portal
> (`auth:applicant`) actively enforce login.

### HRM recruitment endpoints (exact)

All under prefix `recruitment`, name prefix `recruitment.`:

| Method | URL | Route Name | Controller@Method | Returns |
|---|---|---|---|---|
| GET | `/hrm/recruitment/job-postings` | `job-postings.index` | `JobPostingController@index` | Inertia `JobPosting` page |
| GET | `/hrm/recruitment/job-postings/create` | `job-postings.create` | `@create` | Inertia page |
| POST | `/hrm/recruitment/job-postings` | `job-postings.store` | `@store` | redirect |
| GET | `.../export` | `job-postings.export` | `@export` | CSV |
| GET | `.../job-postings/{job_posting}` | `job-postings.show` | `@show` | Inertia page |
| GET | `.../job-postings/{job_posting}/edit` | `job-postings.edit` | `@edit` | Inertia page |
| PUT | `.../job-postings/{job_posting}` | `job-postings.update` | `@update` | redirect |
| DELETE | `.../job-postings/{job_posting}` | `job-postings.destroy` | `@destroy` | redirect |
| POST | `.../{job_posting}/publish` · `unpublish` · `close` · `reopen` · `duplicate` · `archive` · `reactivate` | `*` | `@publish` etc. | redirect |
| GET | `/hrm/recruitment/applications` | `applications.index` | `ApplicantController@index` | Inertia `Applications` page |
| GET | `/hrm/recruitment/applications/stats` | `applications.stats` | `StatsController@stats` | JSON |
| GET | `/hrm/recruitment/applications/export` | `applications.export` | `@export` | CSV |
| POST | `/hrm/recruitment/applications` | `applications.store` | *(no method — dead)* | — |
| GET | `/hrm/recruitment/applications/{id}/profile` | `applications.profile` | `ApplicantController@getProfile` | JSON profile |
| POST | `.../applications/{id}/start-screening` | `applications.start-screening` | `@startScreening` | JSON |
| POST | `.../applications/{id}/screening` | `applications.screening` | `@saveScreening` | JSON |
| POST | `.../applications/{id}/reject` | `applications.reject` | `@rejectApplication` | redirect + notification |
| POST | `.../applications/bulk-update` | `applications.bulk-update` | *(no method — dead)* | — |
| GET | `/hrm/recruitment/applications/{id}` | `applications.show` | *(no method — dead)* | — |
| PUT | `.../applications/{id}` | `applications.update` | `@update` | redirect |
| DELETE | `.../applications/{id}` | `applications.destroy` | `@destroy` | redirect |
| GET | `/hrm/recruitment/interviews` | `interviews.index` | `ApplicantController@getShortlistedApplicants` | Inertia `Interviews` page |
| POST | `/hrm/recruitment/interviews` | `interviews.store` | `InterviewController@store` | JSON |
| GET | `/hrm/recruitment/interviews/list` | `interviews.list` | `InterviewController@index` | JSON |
| GET | `/hrm/recruitment/interviews/upcoming` | `interviews.upcoming` | `@upcoming` | JSON |
| GET | `/hrm/recruitment/interviews/{id}` | `interviews.show` | `@show` | JSON |
| PUT | `/hrm/recruitment/interviews/{id}` | `interviews.update` | `@update` | JSON |
| POST | `/hrm/recruitment/interviews/{id}/complete` | `interviews.complete` | `@complete` | JSON |
| POST | `/hrm/recruitment/interviews/{id}/cancel` | `interviews.cancel` | `@cancel` | JSON |
| POST | `/hrm/recruitment/interviews/{id}/reschedule` | `interviews.reschedule` | `@reschedule` | JSON |
| POST | `/hrm/recruitment/interviews/{id}/no-show` | `interviews.no-show` | `@noShow` | JSON |
| POST | `/hrm/recruitment/interviews/{id}/select` | `interviews.select` | `@selectCandidate` | JSON |
| GET | `/hrm/recruitment/interviewers` | `interviews.interviewers` | `@getInterviewers` | JSON |

### Applicant portal endpoints (exact)

All under `auth:applicant` + `/applicant` prefix (name prefix `applicant.`):

| Method | URL | Route Name | Controller | Notes |
|---|---|---|---|---|
| GET | `/applicant/dashboard` | `dashboard` | `Applicant\DashboardController@index` | stats + job recs |
| GET | `/applicant/profile` | `profile.index` | `Profile\ProfileController@index` | auto-creates profile row |
| POST | `/applicant/profile/update` | `profile.update` | `@update` | multipart, resumes/photo |
| GET | `/applicant/profile/completion` | `profile.completion` | `@completionStatus` | JSON gate for applying |
| GET | `/applicant/profile/address` · `education` · `skills` | `profile.*` | JSON endpoints | |
| GET | `/applicant/jobs` | `jobs.index` | `Jobs\JobsController@index` | merges position + app state |
| GET | `/applicant/jobs/search` | `jobs.search` | `@search` | filtered re-render |
| GET | `/applicant/jobs/resumes` | `jobs.resumes` | `@getResumes` | JSON resume paths |
| POST | `/applicant/jobs/{id}/apply` | `jobs.storeApplication` | `@storeApplication` | creates application |
| GET | `/applicant/applications` | `applications.index` | `Application\ApplicationController@index` | list page |
| GET | `/applicant/applications/{id}/details` | `applications.details` | `@details` | JSON |
| POST | `/applicant/applications/{id}/withdraw` | `applications.withdraw` | `@withdraw` | status → Withdrawn |
| GET | `/applicant/interviews` | `interviews.index` | `Interviews\InterviewsController@index` | |
| GET | `/applicant/notifications` | `notifications.index` | `Notifications\NotificationsController@index` | |
| POST | `/applicant/notifications/{id}/mark-read` · `mark-all-read` | `notifications.*` | `@markAsRead` / `@markAllAsRead` | JSON |

---

## 6. Authentication & Authorization

### Internal employees (`web` guard)

- Login: `POST /login` → `Auth\AuthenticatedSessionController@store` (validates `is_active`,
  rate-limited 5 tries per email+IP).
- Alternate: `POST /employee-login` → `EmployeeLoginController` (login by **employee_id + password**,
  trainees blocked).
- Password reset / email verification via standard Breeze controllers.
- **Unified logout** (`routes/auth.php` closure): detects `client` or `web` guard, logs the active one out,
  invalidates session, regenerates token, redirects appropriately.

### Applicants (`applicant` guard) — OTP flow

Registration is **email + password + OTP** (no admin approval):

1. `GET /applicant/register` → `Auth/Register.vue`
2. `POST /applicant/register` → `RegisteredUserController@applicantStore`
   - No existing account → generate 6-digit OTP (bcrypt hashed), `setOtp` (10-min expiry),
     send `App\Mail\OtpMail` → redirect to `verify-otp`.
   - Existing verified → "already registered" error.
   - Existing unverified + locked → lockout error (progressive: 5m / 15m / 30m / 60m / 120m).
   - Existing unverified, lockout_cycle ≥ 5 → permanent block.
3. `GET /applicant/verify-otp` → `Auth/VerifyOtp.vue` (auto-submits at 6 digits, live lockout countdown).
4. `POST /applicant/verify-otp` → `verifyOtp`
   - Valid → `markEmailAsVerified()`, clear OTP, `Auth::guard('applicant')->login()` → dashboard.
   - Invalid → increments `otp_attempts`; at 5 attempts increments `lockout_cycle` + sets `otp_locked_until`.
5. `POST /applicant/resend-otp` → new OTP (60s cooldown, blocked during lockout).

Login: `POST /applicant/login` → if unverified, bounce to OTP; else dashboard.

### Clients (`client` guard)

- Register → `Client` with `status = 'pending'` (admin approval before login).
- Login → only `status ∈ {approved, active}` allowed.

> **Known gap:** the `supplier` guard/routes do not exist in `config/auth.php` or any route file,
> although `SupplierAuthController` and the Vue pages reference them.

---

## 7. HRM Recruitment Module (Deep Dive)

### 7.1 Job Postings

**Data model chain:** `JobPosting` (Hiring "advertisement") → belongs to `Position` (generic job
title with description/qualifications/requirements) → belongs to `Department`.

How a posting is filled in and published:

1. **HR creates** a job posting in `JobPosting.vue` (`/hrm/recruitment/job-postings`).
   - Form fields include: `posting_id` (auto code JOB-YYYYMM-XXXX), `position_id`, title, department,
     salary range + `salary_visibility`, employment type, work mode/location/schedule,
     `require_initial_interview`, `require_final_interview`, `applicant_stats`, `recruitment_notes`,
     `closing_date`.
2. **Initial state:** `status = 'Draft'`. HR then hits the **publish** button
   (`POST .../job-postings/{id}/publish`) → `status = 'Published'`.
   Only `forCareers()` postings (Published, not archived, closing date not passed) are visible to
   applicants, and `total_applications`/`shortlisted`/`interviewed`/`offered`/`hired_count` counters
   are tracked on the posting.
3. Closing / reopening / archiving / reactivating / duplicating are separate small endpoint actions.
4. **Candidate-facing surface:** applicants see `forCareers()` rows with description/qualifications/
   required_skills **merged from the Position model** server-side, plus each applicant's own
   application state (`has_applied`, `application_status`, `application_date`, `is_withdrawn`).

### 7.2 Applications (the list you asked about)

**Page:** `/hrm/recruitment/applications` → `ApplicantController@index` returns `Applications.vue`
with props `applications`, `metrics`, `filters`, `filterOptions`.

**How each card's data gets assembled (index):**

```
Application  ──belongsTo──►  JobPosting            (title, department, salary, work_location)
  ├──belongsTo──►  ApplicantAccount                (the auth identity)
  │      └──hasOne──►  ApplicantProfile            (full personal/address/education/skills/experience)
  ├──hasOne──►  ApplicationScreening               (screening checklist + result)
  └──hasOne──►  ApplicationRejection               (reason + feedback)
```

`index()` eager-loads all of these, then **maps** each row into a flat array where profile data
preferentially replaces the application snapshot (`$profile?->first_name ?? $app->first_name`, etc.),
so the Vue table always shows the freshest candidate info. It also computes metrics
(total/submitted/screening/shortlisted/interview/hired/rejected).

**Profile modal:** when HR clicks **View**, `Applications.vue` fires
`axios.get('/hrm/recruitment/applications/{id}/profile')` → `getProfile()` loads the application,
its profile, the linked **Position** (for qualifications/required skills to compare against), and
returns a heavily nested JSON: `{ application, personal, address, education, employment, emergency, job_posting, position }`.

**Screening flow (status: Submitted → Screening → Shortlisted):**

1. HR clicks **Screen** → `openScreeningModal` (shown if status `Submitted` or `Screening`).
2. `start-screening` → `startScreening()` → `ApplicationWorkflowService::startScreening()`:
   - `DB::transaction`,
   - checks transition `Submitted → Screening` is **allowed** (state machine — see §8),
   - creates an `application_screenings` row with all checklist booleans `false`, `screened_by = current user`.
3. HR checks boxes + picks **Passed** or **Rejected** → `saveScreening()`:
   - Validates the 6 checklist booleans + `result (passed|rejected)`.
   - `firstOrNew` the screening row, fills + saves (`screened_at = now()`).
   - **Passed** → `workflow->shortlist()` → status `Shortlisted`.
   - **Rejected** → status `Rejected` + creates an `application_rejections` row
     (`stage: screening`, `reason: Failed screening`, `feedback`).
4. **Reject** button (any stage) → `rejectApplication()`: sets status `Rejected`, writes rejection
   record, and **notifies the applicant** via `ApplicationRejectedNotification`
   (Laravel `notifications` table → visible in applicant portal + optionally email).

### 7.3 Interviews

**How candidates get to the Interviews page** (`/hrm/recruitment/interviews`):

```
Application status = Shortlisted | Interview Scheduled | Interviewed
        ──► ApplicantController@getShortlistedApplicants
        ──► each applicant includes latest_interview (from interviews table, status Scheduled)
        ──► props: applicants[], metrics{ total, shortlisted, interview_scheduled, interviewed }
        ──► Interviews.vue
```

**Scheduling an interview** (`POST /hrm/recruitment/interviews` → `InterviewController@store`):

Input validated: `application_id`, `candidate_name`, `position`, `type`
(`Initial Interview|Technical Interview|Final Interview`), `method` (`Online|Onsite`),
`location`/`meeting_link` (required_if method), `date` (≥ today), `start_time`, `end_time`,
`interviewer_id`, `notes`. End time must be after start time.

What `store` does — in order:
1. `Interview::create(...)` with `status = 'Scheduled'`, `created_by = Auth::id()`.
   - **Temporary interviewer:** `temporaryInterviewerId()` guarantees `users.id = 2` exists
     ("temporary.interviewer@montierp.com") and assigns it.
2. **Updates the application status → `Interview Scheduled`.**
3. **In-app notification:** `$applicant->notify(new InterviewScheduledNotification(...))` to the
   `applicant_accounts` row → shows in the applicant's Notifications page.
4. **Email:** `sendInterviewEmail()` sends `InterviewScheduledMail` to
   `profile->email ?? application->email ?? account->email`.
5. Returns JSON `{ success, message, data, notification_sent, email_sent }`.

**Lifecycle actions on an interview** (all small axios POSTs from `Interviews.vue`):

| Action | Endpoint | What changes |
|---|---|---|
| Reschedule | `POST .../interviews/{id}/reschedule` | new date/time/method; `status = 'Scheduled'`; application back to `Interview Scheduled`; re-emails |
| Cancel | `POST .../interviews/{id}/cancel` | `status = 'Cancelled'`; application reverted to `Shortlisted` |
| No Show | `POST .../interviews/{id}/no-show` | `status = 'No Show'` |
| Complete | `POST .../interviews/{id}/complete` | `status = 'Completed'`, sets `result` + `evaluation`; **Passed → application `Selected`**, **Failed → `Rejected`** |
| Select candidate | `POST .../interviews/{id}/select` | `status = 'Completed'`, `result = 'Passed'`; application `Selected` |

**The interview details modal** (the one with "Start Evaluation") shows candidate info, interview
type/method/date/time, interviewer, meeting link / location, notes, and (if completed) result +
evaluation. Buttons are conditional on status:
- `Scheduled` → Reschedule / Cancel / No Show / **Start Evaluation** (opens the evaluation modal with
  Passed/Failed radios + evaluation textarea → `complete`).
- `Completed` + Passed + application `Interviewed` → **Select Candidate**.

> **Recent change:** the "Complete Interview" button in the details modal was renamed to
> **"Start Evaluation"** (`Interviews.vue`), matching the section in §12.

---

## 8. Application Status State Machine

Backed by `App\Enums\ApplicationStatus`:

```
Submitted → Screening → Shortlisted → Interview Scheduled → Interviewed → Selected → Job Offer
                                                                                ↓
Offer Accepted → Pre-employment → Onboarding → Hired                            Rejected / Withdrawn (any time)
```

- Full enum order: `Submitted, Screening, Shortlisted, Interview Scheduled, Interviewed, Selected,
  Job Offer, Offer Accepted, Pre-employment, Onboarding, Hired, Rejected, Withdrawn`.
- **Only two transitions are currently enforced** by the state machine (`ApplicationStatus::allowedTransitions()`):
  - `Submitted → Screening`
  - `Screening → Shortlisted`
- Everything else (e.g., `Shortlisted → Interview Scheduled`) is done **directly on the model** by the
  controllers (`$application->status = '...'; $application->save()`), NOT through the workflow service.
  Any attempt to use `ApplicationWorkflowService::transitionTo()` for an unlisted transition throws
  `InvalidArgumentException`.

> **Consequence:** the `Applications.vue` status dropdown (via `PUT /applications/{id}`, which calls
> `workflow->transitionTo()`) can only legally move applications through the two allowed transitions;
> most dropdown picks would error out on the backend.

---

## 9. Applicant Portal (Deep Dive)

### 9.1 Registration / OTP / Login

Detailed in §6. Data written to `applicant_accounts`:
`email`, `password` (hashed), `is_active=true`, `lockout_cycle=0`, then `otp_hash`, `otp_expires_at`,
`otp_last_sent_at`; on success `email_verified_at`; on login `last_login_at`.

**Security constants** (in `RegisteredUserController` + `ApplicantAccount`):
`MAX_OTP_ATTEMPTS = 5`, `LOCKOUT_DURATIONS = [1=>5, 2=>15, 3=>30, 4=>60, 5=>120]` minutes,
`MAX_LOCKOUT_CYCLES = 5`, `OTP_EXPIRY_MINUTES = 10`, `RESEND_COOLDOWN_SECONDS = 60`.

### 9.2 Profile

- On first visit, `GET /applicant/profile` **auto-creates** the `applicant_profiles` row.
- Saving is a **multipart upload** (`forceFormData: true`) to `POST /applicant/profile/update`:
  - personal + address + education fields,
  - `skills[]`, `work_experience[]` (company/position/start/end/responsibilities),
  - `profile_photo` (≤2MB → `public/profile_photos/{uuid}.{ext}`),
  - one or more `resumes[]` (≤5MB, pdf/doc/docx → `public/resumes/{uuid}.{ext}`),
  - `resume_to_delete[]` (existing paths to remove),
  - `emergency_contact.*` (create/update/delete if blank),
  - **syncs email change back to `applicant_accounts.email`.**
- **Completion gate:** `getRequiredFields()` = first_name, last_name, email, phone, birth_date,
  gender, civil_status, street, barangay, city, province, zip_code. `isComplete()` /
  `getCompletionPercentage()` drive the apply-gate, and `completionStatus()` JSON feeds the UI.

### 9.3 Job search & Apply

- `GET /applicant/jobs` → `JobsController@index`: lists `forCareers()` postings, merges **Position**
  description fields onto each job and each applicant's own application state, plus `filters`
  (departments/employment types/work locations/work modes).
- **Job description is viewed in a modal** on the Jobs page (`viewJobDetails(job)` in
  `Dashboard/APPLICANTS/Jobs/index.vue`) — no server round-trip; data already came with the page.
  (This is the modal whose loading behavior was copied to the HRM Applications page — see §12.)
- **Apply** button → `applyForJob(job)`:
  - withdrawn → reopen form; already applied → go to My Applications;
  - profile incomplete → **"Profile Incomplete" modal** listing missing fields → go to Profile;
  - else application modal: `notice_period` (`Immediate|15_Days|30_Days|60_Days`), `availability_date`
    (≥ today), `cover_letter` (≤5000), and either an existing resume (`resume_path`) or an upload
    (`resume_file`).
- **Submit:** `router.post(route('applicant.jobs.storeApplication', job.id), formData)` →
  `JobsController@storeApplication`:
  1. Auth required (401 JSON if not logged in).
  2. `JobPosting::forCareers()->findOrFail($id)` — cannot apply to draft/closed/expired.
  3. Validate the form fields above.
  4. **Profile gate:** 422 JSON if profile incomplete.
  5. **Duplicate gate:** 422 JSON if an existing non-Withdrawn application exists.
  6. In a `DB::transaction`: upload new resume (also appended to profile `resumes` array), create the
     `applicant_applications` row (name/email/phone snapshot from profile, `status='Submitted'`,
     `application_date=now()`), `increment('total_applications')` on the job posting, and if the prior
     application was `Withdrawn`, update **that** row instead of creating a new one (re-apply).
  7. Redirect to `applicant.applications.index` with success flash.

### 9.4 Application tracking

- `GET /applicant/applications` → list with job title/department/employment type/work mode/status/dates.
- `POST /applicant/applications/{id}/withdraw` → sets status `Withdrawn`.
  > **Known bug:** `withdraw()` only allows legacy statuses `Pending` / `Under Review`, but new
  > applications are stored as `Submitted` / `Screening` — so withdrawal likely never matches real data.
- Dashboard (`Applicant\DashboardController@index`) passes stats + recent applications +
  upcoming interviews + **recommended jobs** (skill-based `matchScore` 30–100).

---

## 10. Database Schema

### Core recruitment tables

**`applicant_accounts`** (auth identity)
`id, email, password, email_verified_at, otp_hash, otp_expires_at, otp_attempts, otp_locked_until,
otp_last_sent_at, is_active, last_login_at, lockout_cycle, notification prefs`

**`applicant_profiles`**
`id, applicant_account_id (unique FK cascade), first_name, middle_name, last_name, suffix, birth_date,
gender, civil_status, citizenship, religion, weight, height, place_of_birth, street, barangay, city,
province, zip_code, highest_education, school, course, graduation_year, elementary/high/college/vocational
(+ years), special_skills, skills (json), work_experience (json), machine_operation, referred_by,
previous_employment_*, related_employees, languages, emergency_name, emergency_relationship,
emergency_phone, emergency_address, resumes (json), resume_path, profile_photo_path`
→ `hasOne applicant_emergency_contacts`

**`applicant_applications`** (SoftDeletes)
`id, applicant_account_id (FK), job_posting_id (FK), first_name, middle_name, last_name, email, phone,
cover_letter, expected_salary, availability_date, notice_period, resume_path, status
(default Submitted), application_date, reviewed_by, reviewed_at, notes`
Relations: `jobPosting`, `applicantAccount`, `profile`, `rejection`, `screening`, `interviews`.

**`job_postings`** (SoftDeletes)
`id, posting_id (JOB-YYYYMM-XXXX unique), title, position_id (FK), department, employment_type,
employment_type_id (FK), salary_min, salary_max, salary_visibility, vacancies, filled_vacancies,
total_applications, shortlisted, interviewed, offered, hired_count, rejected, status (Draft default),
work_mode, work_location, work_schedule, require_initial_interview, require_final_interview,
applicant_stats, recruitment_notes, closing_date, published_date, archived_at`
Scopes: `forCareers()` (published, not archived, closing date null/future).

**`positions`**
`id, name, code, description, responsibilities, qualifications, required_skills, required_training,
required_certifications, required_equipment, department_id` → belongsTo Department

**`application_screenings`**
`id, application_id (FK cascade), screened_by (users FK, default 1), resume_reviewed,
education_verified, work_experience_reviewed, skills_reviewed, qualifications_met,
applicant_info_reviewed (booleans), result (passed|rejected), notes, screened_at`

**`application_rejections`**
`id, application_id (FK cascade), rejected_by (users FK nullable), stage
(screening|interview|offer), reason, feedback, rejected_at`

**`interviews`**
`id, application_id (FK cascade), interviewer_id (users FK nullable), candidate_name, position,
type (Initial|Technical|Final), method (Online|Onsite), location, meeting_link, date, start_time,
end_time, status (Scheduled|Rescheduled|Completed|Cancelled|No Show), result, evaluation,
created_by, updated_by`

**`notifications`** — standard Laravel morph `notifiable_type/id, data, read_at`.

### Other primary modules (overview)

Department, EmploymentType, Employees, Attendance, Leave, Payroll, Training (HRM);
Users, Roles, Permissions, ModuleAccess, Tickets, Assets, Audit/Auth Logs (IT);
Leads, CrmInterviews, Trainees, Approvals, CustomerProfiles (CRM); plus sales/orders/suppliers/
warehouse for the operations side.

---

## 11. Frontend Architecture

### Bootstrapping

- `resources/js/app.ts` — `createInertiaApp` with page resolver `resolvePageComponent('./Pages/${name}.vue')`,
  registers `ZiggyVue`, sets a gray top progress bar.
- `resources/views/app.blade.php` — single root view: `@routes` (window.Ziggy), `@vite([app.ts, page])`,
  `@inertiaHead`, `@inertia`.
- `resources/js/Layouts/AuthenticatedLayout.vue` — picks the sidebar (HRM/IT/CRM/Applicant) by
  URL/role; runs the GPS **geofence** watcher (sends `X-User-Lat`/`X-User-Lng` headers; Swal
  "Security Violation" on `flash.geofence_error`).
- Shared props middleware `app/Http/Middleware/HandleInertiaRequests.php` — injects
  `auth.user`, `auth.applicant`, `permissions`, `ziggy`, `flash`.

### Page → component mapping

| Route | Vue component (`Pages/...`) |
|---|---|
| `/hrm/dashboards` | `Dashboard/HRM/HRMDashboard.vue` |
| `/hrm/recruitment/job-postings` | `Dashboard/HRM/JobPosting.vue` |
| `/hrm/recruitment/applications` | `Dashboard/HRM/Applications.vue` |
| `/hrm/recruitment/interviews` | `Dashboard/HRM/Interviews.vue` |
| `/applicant/dashboard` | `Dashboard/APPLICANTS/Dashboard.vue` |
| `/applicant/jobs` | `Dashboard/APPLICANTS/Jobs/index.vue` |
| `/applicant/profile` | `Dashboard/APPLICANTS/Profile/index.vue` |
| `/applicant/applications` | `Dashboard/APPLICANTS/Application/index.vue` |
| `/applicant/notifications` | `Dashboard/APPLICANTS/Notifications/index.vue` |
| `/applicant/login` · `/register` · `/verify-otp` | `Auth/Login.vue` · `Register.vue` · `VerifyOtp.vue` |
| `/apply` | `Auth/apply.vue` (public 3-step application form) |

### UI conventions

- HRM pages: slate/blue gradients, `data-driven` potentially duplicated layout sections; each page is
  largely self-contained (`<script setup>`, `axios`, `vue3-toastify`).
- Applicant pages share the beige/cream textile branding (`#F7F5EF`, `#1F4E79` navy, `#2F6B45`
  green accent, weave-pattern backgrounds).

---

## 12. Known Issues & Technical Debt

1. **Auth temporarily disabled on HRM/IT routes** — comments say "restore middleware before production".
2. **State machine is partial** — only `Submitted→Screening→Shortlisted` are enforced; all later
   transitions are raw model saves. The `Applications.vue` status dropdown (`PUT /applications/{id}`)
   therefore frequently fails via `transitionTo()`.
3. **Dead routes** — `applications.store`, `applications.bulk-update`, `applications.show` have no
   controller methods; `It routes` reference lowercase folder names (works on Windows).
4. **Withdraw mismatch** — applicant `withdraw()`/`count()`/`timeline()` compare legacy statuses
   (`Pending`, `Under Review`, `Interview`) never written by the new enum flow.
5. **Missing Vue pages** referenced by controllers: `APPLICANTS/Jobs/show`, `Jobs/apply`,
   `Application/show`, `Application/history`, `Interviews/show`.
6. **Routes with missing controller methods**: `profile.personal/contact/resume/upload-resume/
   delete-resume`, `interviews.calendar/cancel`, `account.activity/update/deactivate/reactivate`.
7. **`resources/js/ziggy.js` is stale** — not imported anywhere; live routes come from `@routes`.
8. **Stale `route('dashboard')`** references (Breeze pages, `User::getDashboardPathAttribute()`,
   `LoginController`) while the `dashboard` route is commented out.
9. **`InterviewController` temporary interviewer** — always assigns `users.id=2`.
10. **Interviews page likely-buggy refresh** — `Promise.all` fetches both JSON `/interviews/list`
    and the Inertia page `/interviews`; the second returns HTML.
11. **Secrets committed** — SMTP app password + `APP_KEY` in `.env`; rotate before any sharing.
12. **Supplier portal incomplete** — no guard/routes wired despite controller + pages existing.

### Recent UI changes (tracked)
- **HRM Applications page** (`Dashboard/HRM/Applications.vue`): added a lazy-loading **start-screen
  overlay** on mount — fixed full-screen blurred backdrop + spinner + "Loading applications...",
  body scroll locked, fades out after ~500 ms (transplanted from the applicant Jobs job-details modal pattern).
- **Interviews page** (`Dashboard/HRM/Interviews.vue`): renamed the interview **details-modal** button
  from "Complete Interview" to **"Start Evaluation"** (scheduling/evaluation modal unchanged).