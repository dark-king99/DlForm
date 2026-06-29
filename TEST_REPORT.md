# ✅ Test Report — Digital Liberia Internship Application

Full-stack test pass covering **HTML pages, PHP backend, MySQL database, security,
resilience, and a real end-to-end usage test**. Run against PHP 8 + MariaDB 10.11
(MySQL-compatible) with the live `submit.php` endpoint.

**Result: all groups passed (A–F).**

---

## A. Database schema (`backend/schema.sql`)
| # | Check | Result |
|---|-------|--------|
| A1 | `schema.sql` loads with no errors | ✅ |
| A2 | Tables created: `internship_applications`, `application_reviews` | ✅ |
| A3 | `internship_applications` has all **92** columns | ✅ |
| A4 | Indexes present: `PRIMARY`, `idx_email`, `idx_submitted_at`, `idx_status`, `idx_name` | ✅ |
| A5 | Foreign key `fk_review_application` → `internship_applications` | ✅ |
| A6 | `total_score` is a STORED GENERATED column | ✅ |

## B. HTML / static delivery
| # | Check | Result |
|---|-------|--------|
| B1 | `index.html`, `apply.html`, CSS, JS, both logos all return **200** | ✅ |
| B2 | Form posts to `backend/submit.php` | ✅ |
| B3 | All asset references resolve (css / js / img) | ✅ |
| B4 | Both pages well-formed (`<!DOCTYPE html>` … `</body></html>`) | ✅ |
| B5 | All **15 sections** present in the form | ✅ |

## C. Backend logic & security (`backend/submit.php`)
| # | Check | Result |
|---|-------|--------|
| C1 | GET request rejected (method guard) | ✅ |
| C2 | Empty POST → validation error listing missing fields | ✅ |
| C3 | Invalid email rejected | ✅ |
| C4 | Missing consent (agreement / certify / data) rejected | ✅ |
| C5 | XSS payload in a field is HTML-escaped in output (no raw `<script>`) | ✅ |
| C6 | SQL-injection payload stored as literal text; table intact (prepared statements) | ✅ |

## D. Usage test — real applications (HTML → PHP → MySQL)
Created 5 applications through the live endpoint, references `DL/IPF/001-00001…00005`.

| # | Check | Result |
|---|-------|--------|
| D1 | Applicant **with photo upload** stored; file written to `backend/uploads/`, path saved | ✅ |
| D2–D5 | Varied applicants (Cybersecurity, Graphic Design, Data Analytics, accommodation) stored | ✅ |
| D6 | All rows queryable with correct field values | ✅ |
| D7 | Multi-value checkboxes (`areas[]`, `documents[]`) stored comma-joined | ✅ |
| D8 | Sequential reference numbers generated | ✅ |
| D9 | Empty optional typed fields (DATE/INT/ENUM) stored as `NULL` (strict-mode safe) | ✅ |
| D10 | Special accommodation captured | ✅ |

## E. Review lifecycle & reporting (Section 15)
| # | Check | Result |
|---|-------|--------|
| E1 | Reviewer scorecards inserted; `total_score` auto-computed (e.g. 19+18+17+18+19 = **91**) | ✅ |
| E2 | `application_status` pipeline driven from recommendations | ✅ |
| E3 | Reporting query — most-requested first-choice departments | ✅ |
| E4 | FK **cascade** — deleting an application removes its review | ✅ |
| E5 | `updated_at` auto-updates on row change | ✅ |

## F. Resilience & integrity
| # | Check | Result |
|---|-------|--------|
| F1 | Database unavailable → friendly message, **no raw DB error leaked** | ✅ |
| F2 | `php -l` clean on `submit.php` and `config.php` | ✅ |
| F3 | `node --check` clean on `animations.js` | ✅ |
| F4 | Browser-driven submission (Playwright): HTML5 validation blocks incomplete form, then full submit lands on the **Application Received** page with a reference number; row persisted; **zero JS page errors** | ✅ |

---

## How to reproduce

```bash
# 1. Build DB and start it (see backend/SETUP.md)
mysql < backend/schema.sql

# 2. Serve with DB credentials
DL_DB_USER=dl_intern_app DL_DB_PASS=… DL_DB_NAME=digital_liberia_internship \
  php -S 127.0.0.1:8000

# 3. Open http://127.0.0.1:8000/apply.html, submit, and verify:
#    SELECT id, first_name, last_name, application_status FROM internship_applications;
```

_Test data shown above is sample/synthetic and is not committed to the repository._
