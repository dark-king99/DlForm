# Digital Liberia — 1-Year Internship Placement Program

A professional web landing site and **Intern Bio-Data Form** for the
**Digital Liberia Technology and Enhancement Program**. It collects applicants'
personal information, academic background, skills, emergency contacts, and
consent for the 1-Year Internship Placement Program.

> _All information provided shall remain confidential and is used solely for
> internship screening, placement, training, and administrative purposes._

---

## ✨ Features

- **Landing page** (`index.html`) — program overview, 18+ technology tracks,
  how-it-works steps, benefits, and call-to-action.
- **Intern Bio-Data Form** (`apply.html`) — a faithful, multi-section web
  version of the official form **DL/IPF/001** (Sections 1–15).
- **Light & Dark mode** — pure **HTML + CSS** theme toggle (checkbox hack),
  also respects the visitor's system preference.
- **Digital Liberia branding** — the official **red & blue** palette, the logo,
  animations, and icons throughout.
- **Blurred logo watermark** sits behind the form, exactly as requested.
- **PHP backend** (`backend/submit.php`) — validates, sanitises, and stores
  submissions in **MySQL** via prepared statements.

## 🧱 Tech Stack

| Layer | Technology |
|-------|------------|
| Pages | **HTML5 + CSS3 only** (no JS frameworks) |
| Backend logic | **PHP** (Intern Bio-Data form handler) |
| Database | **MySQL** — full schema in `backend/schema.sql` |

## 📂 Project structure

```
DlForm/
├── index.html              # Landing page
├── apply.html              # Intern Bio-Data Form (DL/IPF/001)
├── assets/
│   ├── css/styles.css      # Theme system, light/dark, animations
│   └── img/
│       ├── logo.png            # Full-colour Digital Liberia logo
│       └── logo-watermark.png  # Faint logo for the blurred form background
└── backend/
    ├── config.php          # MySQL connection settings (env-driven)
    ├── submit.php          # Form handler (validation + insert)
    ├── schema.sql          # ✅ Full MySQL database (tables, FK, indexes)
    ├── SETUP.md            # How to build, connect & test the database
    ├── DATABASE_TASK.md    # Original build assignment (for evaluation)
    └── uploads/            # Uploaded photos/docs (git-ignored)
```

## 🗄️ The MySQL database

The complete database is provided in **[`backend/schema.sql`](backend/schema.sql)**:

- **`internship_applications`** — one row per submitted Bio-Data Form (Sections 1–14,
  92 columns), with `ENUM`s for fixed choices, proper `DATE`/`INT` types, an
  `application_status` pipeline, timestamps, and indexes on `email`, `submitted_at`,
  `status`, and applicant name.
- **`application_reviews`** — Section 15 "For Official Use Only" scorecard, linked by
  foreign key, with an auto-computed `total_score` (generated column, out of 100).

It was **verified end-to-end** (schema load → live form POST → stored row → review
scorecard). Build and connection steps are in **[`backend/SETUP.md`](backend/SETUP.md)**.

> `backend/DATABASE_TASK.md` remains as the original "build the database" assignment
> for evaluating a developer; `schema.sql` is the reference solution.

## 🚀 Running locally

```bash
# 1. Build the database
mysql -u root -p < backend/schema.sql

# 2. Set DB credentials (see backend/SETUP.md) and serve the site
php -S localhost:8000        # from the project root
# then visit http://localhost:8000/index.html
```

Submitting the form stores the application and returns a confirmation page with a
reference number (e.g. `DL/IPF/001-00001`).

---

© 2026 Digital Liberia, Inc. · 19th Street Sinkor, Coleman Avenue, Monrovia, Liberia
· info@digitalliberia.com · Form Ref. DL/IPF/001
