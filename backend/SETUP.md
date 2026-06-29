# 🛠️ Database Setup — Digital Liberia Internship Application

This guide explains how to build and connect the **MySQL** database used by the
Intern Bio-Data Form. The full schema lives in **[`schema.sql`](schema.sql)**.

> The schema was authored and **verified end-to-end** against MariaDB 10.11
> (MySQL-compatible): schema load → live form POST through `submit.php` →
> row stored → review scorecard with an auto-computed total.

---

## 1. Prerequisites

- MySQL 8.0+ **or** MariaDB 10.4+
- PHP 8.0+ with the `pdo_mysql` extension (`php -m | grep pdo_mysql`)

## 2. Create the database & tables

```bash
# from the project root
mysql -u root -p < backend/schema.sql
```

This creates:

| Object | Purpose |
|--------|---------|
| database `digital_liberia_internship` | the application database |
| table `internship_applications` | one row per submitted Bio-Data Form (92 columns, Sections 1–14) |
| table `application_reviews` | Section 15 "For Official Use Only" scorecard, linked by FK with an auto-calculated `total_score` |

## 3. Create a least-privilege application user (recommended)

Do **not** let the website log in as `root`. Create a dedicated user:

```sql
CREATE USER 'dl_intern_app'@'localhost' IDENTIFIED BY 'CHANGE_ME_strong_password';
GRANT SELECT, INSERT, UPDATE ON digital_liberia_internship.* TO 'dl_intern_app'@'localhost';
FLUSH PRIVILEGES;
```

(The same `GRANT` statements are included, commented out, at the bottom of `schema.sql`.)

## 4. Point the backend at the database

`backend/config.php` reads credentials from environment variables first, then
falls back to local defaults. Set these in your environment / web-server config:

```bash
export DL_DB_HOST=127.0.0.1
export DL_DB_PORT=3306
export DL_DB_NAME=digital_liberia_internship
export DL_DB_USER=dl_intern_app
export DL_DB_PASS='CHANGE_ME_strong_password'
```

Never commit real passwords — `*.env` and `backend/config.local.php` are git-ignored.

## 5. Run & test

```bash
php -S localhost:8000          # from the project root
# open http://localhost:8000/apply.html, fill the required fields, submit
```

**Success** = a green confirmation page with a reference like `DL/IPF/001-00001`.

Verify the row landed:

```sql
SELECT id, first_name, last_name, email, application_status, submitted_at
FROM internship_applications ORDER BY id DESC LIMIT 5;
```

## 6. Reviewing applications (Section 15)

Staff record an evaluation by inserting into `application_reviews`. `total_score`
is generated automatically from the five `score_*` columns (each out of 20):

```sql
INSERT INTO application_reviews
  (application_id, reviewer_name, score_academic, score_technical,
   score_communication, score_interview, score_suitability, recommendation)
VALUES (1, 'Reviewer Name', 18, 17, 16, 15, 19, 'Accepted');

SELECT application_id, reviewer_name, total_score, recommendation
FROM application_reviews;            -- total_score = 85
```

## 7. Useful operational queries

```sql
-- Applications by status
SELECT application_status, COUNT(*) FROM internship_applications GROUP BY application_status;

-- Move an application through the pipeline
UPDATE internship_applications SET application_status = 'Shortlisted' WHERE id = 1;

-- Most-requested first-choice departments
SELECT choice_1, COUNT(*) AS n FROM internship_applications GROUP BY choice_1 ORDER BY n DESC;
```

---

**Confidentiality:** all stored data is confidential and must be used solely for
internship screening, placement, training, and administrative purposes.
