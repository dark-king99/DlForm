# 🗄️ Database Build Task — Digital Liberia Internship Application

> **This is an evaluation task.** The web front-end (`apply.html`) and the
> PHP backend (`backend/submit.php`) are already built. **The MySQL database
> has intentionally NOT been built** — that is *your* assignment. Completing
> it correctly makes the form save real submissions.
>
> Do **not** ask for the finished SQL — write it yourself. Your work will be
> reviewed for correctness, naming, data types, and good practice.

> ℹ️ **Reference implementation available.** A complete, verified solution now
> ships in [`schema.sql`](schema.sql) with setup notes in [`SETUP.md`](SETUP.md).
> Use it to check your answer **after** attempting the task yourself.

---

## 🎯 Objective

Build the MySQL database and table that `backend/submit.php` writes to, then
wire up the connection so a submitted application is stored and a reference
number is returned.

## ✅ What you must deliver

1. **A MySQL database** named `digital_liberia_internship`
   (or update the name in `backend/config.php`).
2. **A table named `internship_applications`** containing **every column
   listed in the contract below**, with sensible data types.
3. **A working connection** — update the credentials in
   `backend/config.php` (host, port, user, password). In production these
   should come from the `DL_DB_*` environment variables, never hard-coded.
4. **Submit `schema.sql`** in this `backend/` folder containing your
   `CREATE DATABASE` + `CREATE TABLE` statements.
5. **A short note** (`SETUP.md`) describing how you created and tested it.

## 🔌 Column contract (what the PHP binds — names must match exactly)

The handler inserts these columns by name. Choose appropriate types
(suggestions in brackets). Add a primary key `id` (AUTO_INCREMENT) yourself.

| Group | Columns |
|-------|---------|
| **Meta** | `application_date` *(DATE)*, `form_number` *(VARCHAR)*, `submitted_at` *(DATETIME)*, `photo_path` *(VARCHAR, nullable)* |
| **1 · Applicant** | `first_name`, `middle_name`, `last_name`, `gender`, `dob_day`, `dob_month`, `dob_year`, `nationality`, `county_origin`, `residential_address` *(TEXT)*, `phone`, `alt_phone`, `email`, `national_id`, `passport_number` |
| **2 · Emergency Contact** | `ec_name`, `ec_relationship`, `ec_phone`, `ec_alt_phone`, `ec_address` *(TEXT)* |
| **3 · Education** | `education_level`, `institution_name`, `program_major`, `year_completed`, `qualification`, `student_status`, `gpa` |
| **4 · Availability** | `start_date` *(DATE, nullable)*, `end_date` *(DATE, nullable)*, `hours_per_week`, `work_schedule`, `can_commute`, `travel_time` |
| **5 · Interests** | `choice_1`, `choice_2`, `choice_3`, `areas_of_interest` *(TEXT)*, `other_area`, `reason_applying` *(TEXT)*, `career_goals` *(TEXT)*, `expectations` *(TEXT)* |
| **6 · Skills** | `computer_skills` *(TEXT)*, `technical_skills` *(TEXT)*, `software_proficiency` *(TEXT)*, `communication_skills` *(TEXT)*, `leadership_experience` *(TEXT)*, `teamwork_experience` *(TEXT)*, `language_skills`, `previous_internship` *(TEXT)*, `volunteer_experience` *(TEXT)*, `certifications` *(TEXT)* |
| **7 · Digital Self-Assessment** | `skill_word`, `skill_graphic`, `skill_programming`, `skill_database`, `skill_networking` |
| **8 · Technology Access** | `own_laptop`, `own_desktop`, `own_smartphone`, `reliable_internet` |
| **9 · References** | `ref1_name`, `ref1_title`, `ref1_org`, `ref1_phone`, `ref1_email`, `ref2_name`, `ref2_title`, `ref2_org`, `ref2_phone`, `ref2_email` |
| **10 · Accommodation** | `needs_accommodation`, `accommodation_details` *(TEXT)* |
| **11 · Professional Links** | `linkedin`, `github`, `portfolio`, `facebook` |
| **12 · Documents** | `documents_checklist` *(TEXT)*, `additional_docs` |
| **13 · Agreement** | `applicant_initials`, `agree_terms` |
| **14 · Consent** | `certify_true`, `consent_data`, `applicant_signature`, `signature_date` *(DATE)* |

> Unless noted, short text fields can be `VARCHAR(255)` and long answers `TEXT`.
> Yes/No and Beginner/Intermediate/Advanced fields are good candidates for `ENUM`.

## 🧪 How to verify you are done

1. Run your `schema.sql` against MySQL.
2. Set credentials in `backend/config.php`.
3. Serve the site with PHP, e.g. from the project root:
   ```bash
   php -S localhost:8000
   ```
4. Open `http://localhost:8000/apply.html`, fill in the required fields, submit.
5. **Success looks like:** a green confirmation page with a reference number
   `DL/IPF/001-00001`.
6. Confirm the row exists:
   ```sql
   SELECT id, first_name, last_name, email, submitted_at
   FROM internship_applications ORDER BY id DESC LIMIT 5;
   ```

## 🌟 Bonus (optional, shows initiative)

- Add `created_at` / `updated_at` timestamp columns with defaults.
- Add an `application_status` column (`ENUM('Received','Shortlisted','Interview','Accepted','Waitlisted','Rejected')` default `'Received'`).
- Add indexes on `email` and `submitted_at`.
- Build the **Section 15 "For Official Use Only"** evaluation scorecard as a
  separate related table (`application_reviews`) linked by `application_id`.

---

**Confidentiality:** all stored data must be treated as confidential and used
solely for internship screening, placement, training, and administrative
purposes.
