-- ============================================================
--  Digital Liberia — 1-Year Internship Placement Program
--  Full MySQL database schema
-- ------------------------------------------------------------
--  Form Reference: DL/IPF/001
--
--  This script creates the complete database used by the
--  Intern Bio-Data Form backend (backend/submit.php):
--    * database  : digital_liberia_internship
--    * table     : internship_applications   (the submitted form)
--    * table     : application_reviews        (Section 15 — official use)
--
--  Column names in `internship_applications` match EXACTLY the
--  fields bound by backend/submit.php.
--
--  Usage:
--    mysql -u root -p < backend/schema.sql
--  or, from the MySQL client:
--    SOURCE backend/schema.sql;
-- ============================================================

-- ---------- Database ----------
CREATE DATABASE IF NOT EXISTS digital_liberia_internship
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE digital_liberia_internship;

-- Clean re-runs (drop child table first because of the FK).
DROP TABLE IF EXISTS application_reviews;
DROP TABLE IF EXISTS internship_applications;

-- ============================================================
--  TABLE: internship_applications
--  One row per submitted Intern Bio-Data Form.
-- ============================================================
CREATE TABLE internship_applications (
    id                      INT UNSIGNED NOT NULL AUTO_INCREMENT,

    -- ----- Meta -----
    application_date        DATE              DEFAULT NULL,
    form_number             VARCHAR(40)       DEFAULT NULL,

    -- ----- Section 1: Applicant Information -----
    first_name              VARCHAR(80)       NOT NULL,
    middle_name             VARCHAR(80)       DEFAULT NULL,
    last_name               VARCHAR(80)       NOT NULL,
    gender                  ENUM('Male','Female')              DEFAULT NULL,
    dob_day                 TINYINT UNSIGNED  DEFAULT NULL,
    dob_month               TINYINT UNSIGNED  DEFAULT NULL,
    dob_year                SMALLINT UNSIGNED DEFAULT NULL,
    nationality             VARCHAR(80)       DEFAULT NULL,
    county_origin           VARCHAR(120)      DEFAULT NULL,
    residential_address     TEXT              DEFAULT NULL,
    phone                   VARCHAR(40)       DEFAULT NULL,
    alt_phone               VARCHAR(40)       DEFAULT NULL,
    email                   VARCHAR(190)      NOT NULL,
    national_id             VARCHAR(80)       DEFAULT NULL,
    passport_number         VARCHAR(80)       DEFAULT NULL,

    -- ----- Section 2: Emergency Contact / Next of Kin -----
    ec_name                 VARCHAR(160)      DEFAULT NULL,
    ec_relationship         VARCHAR(80)       DEFAULT NULL,
    ec_phone                VARCHAR(40)       DEFAULT NULL,
    ec_alt_phone            VARCHAR(40)       DEFAULT NULL,
    ec_address              TEXT              DEFAULT NULL,

    -- ----- Section 3: Educational Background -----
    education_level         ENUM(
                                'High School Diploma',
                                'Certificate',
                                'Vocational / Technical',
                                'Associate Degree',
                                'Bachelor''s Degree',
                                'Master''s Degree',
                                'Other'
                            )                 DEFAULT NULL,
    institution_name        VARCHAR(160)      DEFAULT NULL,
    program_major           VARCHAR(160)      DEFAULT NULL,
    year_completed          VARCHAR(40)       DEFAULT NULL,
    qualification           VARCHAR(160)      DEFAULT NULL,
    student_status          ENUM(
                                'Full-Time Student',
                                'Part-Time Student',
                                'Graduate',
                                'Not Currently Enrolled'
                            )                 DEFAULT NULL,
    gpa                     VARCHAR(20)       DEFAULT NULL,

    -- ----- Section 4: Internship Availability -----
    start_date              DATE              DEFAULT NULL,
    end_date                DATE              DEFAULT NULL,
    hours_per_week          TINYINT UNSIGNED  DEFAULT NULL,
    work_schedule           ENUM('Full-Time','Part-Time','Flexible') DEFAULT NULL,
    can_commute             ENUM('Yes','No')  DEFAULT NULL,
    travel_time             VARCHAR(80)       DEFAULT NULL,

    -- ----- Section 5: Internship Interests -----
    choice_1                VARCHAR(160)      DEFAULT NULL,
    choice_2                VARCHAR(160)      DEFAULT NULL,
    choice_3                VARCHAR(160)      DEFAULT NULL,
    areas_of_interest       TEXT              DEFAULT NULL,  -- comma-separated checkboxes
    other_area              VARCHAR(160)      DEFAULT NULL,
    reason_applying         TEXT              DEFAULT NULL,
    career_goals            TEXT              DEFAULT NULL,
    expectations            TEXT              DEFAULT NULL,

    -- ----- Section 6: Skills & Competencies -----
    computer_skills         TEXT              DEFAULT NULL,
    technical_skills        TEXT              DEFAULT NULL,
    software_proficiency    TEXT              DEFAULT NULL,
    communication_skills    TEXT              DEFAULT NULL,
    leadership_experience   TEXT              DEFAULT NULL,
    teamwork_experience     TEXT              DEFAULT NULL,
    language_skills         VARCHAR(190)      DEFAULT NULL,
    previous_internship     TEXT              DEFAULT NULL,
    volunteer_experience    TEXT              DEFAULT NULL,
    certifications          TEXT              DEFAULT NULL,

    -- ----- Section 7: Digital Skills Self-Assessment -----
    skill_word              ENUM('Beginner','Intermediate','Advanced') DEFAULT NULL,
    skill_graphic           ENUM('Beginner','Intermediate','Advanced') DEFAULT NULL,
    skill_programming       ENUM('Beginner','Intermediate','Advanced') DEFAULT NULL,
    skill_database          ENUM('Beginner','Intermediate','Advanced') DEFAULT NULL,
    skill_networking        ENUM('Beginner','Intermediate','Advanced') DEFAULT NULL,

    -- ----- Section 8: Technology & Internet Access -----
    own_laptop              ENUM('Yes','No')  DEFAULT NULL,
    own_desktop             ENUM('Yes','No')  DEFAULT NULL,
    own_smartphone          ENUM('Yes','No')  DEFAULT NULL,
    reliable_internet       ENUM('Yes','No')  DEFAULT NULL,

    -- ----- Section 9: Professional / Academic References -----
    ref1_name               VARCHAR(160)      DEFAULT NULL,
    ref1_title              VARCHAR(160)      DEFAULT NULL,
    ref1_org                VARCHAR(190)      DEFAULT NULL,
    ref1_phone              VARCHAR(40)       DEFAULT NULL,
    ref1_email              VARCHAR(190)      DEFAULT NULL,
    ref2_name               VARCHAR(160)      DEFAULT NULL,
    ref2_title              VARCHAR(160)      DEFAULT NULL,
    ref2_org                VARCHAR(190)      DEFAULT NULL,
    ref2_phone              VARCHAR(40)       DEFAULT NULL,
    ref2_email              VARCHAR(190)      DEFAULT NULL,

    -- ----- Section 10: Special Accommodation Requirements -----
    needs_accommodation     ENUM('Yes','No')  DEFAULT NULL,
    accommodation_details   TEXT              DEFAULT NULL,

    -- ----- Section 11: Professional Links -----
    linkedin                VARCHAR(255)      DEFAULT NULL,
    github                  VARCHAR(255)      DEFAULT NULL,
    portfolio               VARCHAR(255)      DEFAULT NULL,
    facebook                VARCHAR(255)      DEFAULT NULL,

    -- ----- Section 12: Supporting Documents Checklist -----
    documents_checklist     TEXT              DEFAULT NULL,  -- comma-separated checkboxes
    additional_docs         VARCHAR(255)      DEFAULT NULL,

    -- ----- Section 13: Intern Agreement -----
    applicant_initials      VARCHAR(10)       DEFAULT NULL,
    agree_terms             ENUM('Yes','No')  NOT NULL DEFAULT 'No',

    -- ----- Section 14: Data Privacy Consent -----
    certify_true            ENUM('Yes','No')  NOT NULL DEFAULT 'No',
    consent_data            ENUM('Yes','No')  NOT NULL DEFAULT 'No',
    applicant_signature     VARCHAR(190)      DEFAULT NULL,
    signature_date          DATE              DEFAULT NULL,

    -- ----- Uploaded passport-size photo (relative path) -----
    photo_path              VARCHAR(255)      DEFAULT NULL,

    -- ----- Bookkeeping -----
    submitted_at            DATETIME          NOT NULL,
    application_status      ENUM(
                                'Received',
                                'Shortlisted',
                                'Interview',
                                'Accepted',
                                'Waitlisted',
                                'Rejected'
                            )                 NOT NULL DEFAULT 'Received',
    created_at              TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP
                                                       ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_email (email),
    KEY idx_submitted_at (submitted_at),
    KEY idx_status (application_status),
    KEY idx_name (last_name, first_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: application_reviews
--  Section 15 — "For Official Use Only" evaluation scorecard.
--  One review row per application (extendable to many reviewers).
-- ============================================================
CREATE TABLE application_reviews (
    id                      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    application_id          INT UNSIGNED NOT NULL,

    date_received           DATE              DEFAULT NULL,
    application_number      VARCHAR(40)       DEFAULT NULL,
    reviewer_name           VARCHAR(160)      DEFAULT NULL,
    interview_date          DATE              DEFAULT NULL,
    assigned_department     VARCHAR(160)      DEFAULT NULL,

    -- Evaluation scorecard (each out of 20)
    score_academic          TINYINT UNSIGNED  DEFAULT NULL,
    score_technical         TINYINT UNSIGNED  DEFAULT NULL,
    score_communication     TINYINT UNSIGNED  DEFAULT NULL,
    score_interview         TINYINT UNSIGNED  DEFAULT NULL,
    score_suitability       TINYINT UNSIGNED  DEFAULT NULL,
    -- Total (out of 100) is derived automatically.
    total_score             SMALLINT UNSIGNED
                            AS (
                                COALESCE(score_academic,0)
                              + COALESCE(score_technical,0)
                              + COALESCE(score_communication,0)
                              + COALESCE(score_interview,0)
                              + COALESCE(score_suitability,0)
                            ) STORED,

    recommendation          ENUM('Accepted','Waitlisted','Rejected') DEFAULT NULL,
    placement_decision      VARCHAR(190)      DEFAULT NULL,
    reviewer_signature      VARCHAR(190)      DEFAULT NULL,
    remarks                 TEXT              DEFAULT NULL,

    created_at              TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP
                                                       ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_application (application_id),
    CONSTRAINT fk_review_application
        FOREIGN KEY (application_id)
        REFERENCES internship_applications (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  Optional: dedicated application user (least privilege).
--  Uncomment and set a strong password before running in prod.
-- ============================================================
-- CREATE USER IF NOT EXISTS 'dl_intern_app'@'localhost'
--     IDENTIFIED BY 'CHANGE_ME_strong_password';
-- GRANT SELECT, INSERT, UPDATE
--     ON digital_liberia_internship.*
--     TO 'dl_intern_app'@'localhost';
-- FLUSH PRIVILEGES;
