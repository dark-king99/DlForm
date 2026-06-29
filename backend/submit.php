<?php
/**
 * ============================================================
 *  Digital Liberia — Intern Bio-Data Form handler
 * ------------------------------------------------------------
 *  Receives the POST from apply.html, validates & sanitises the
 *  input, then stores it in MySQL via a prepared statement.
 *
 *  The DATABASE / TABLE is intentionally NOT created here.
 *  See backend/DATABASE_TASK.md for the exact schema the
 *  assigned developer must build for this script to work.
 * ============================================================
 */

declare(strict_types=1);
require __DIR__ . '/config.php';

/* ---------- helpers ---------- */

/** Trim + collapse a scalar POST value to a clean string. */
function field(string $key): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
}

/** Join a multi-value (checkbox) field into a comma-separated string. */
function multi(string $key): string
{
    if (empty($_POST[$key]) || !is_array($_POST[$key])) {
        return '';
    }
    return implode(', ', array_map('trim', $_POST[$key]));
}

/** Render a styled result page that reuses the site stylesheet. */
function render_result(string $type, string $title, string $message): void
{
    $cls = $type === 'success' ? 'notice-success' : 'notice-error';
    http_response_code($type === 'success' ? 200 : 400);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title) ?> — Digital Liberia Internship</title>
  <link rel="icon" type="image/png" href="../assets/img/logo.png" />
  <link rel="stylesheet" href="../assets/css/styles.css" />
</head>
<body class="form-page">
  <input type="checkbox" id="theme-toggle" aria-hidden="true" />
  <div class="form-watermark" aria-hidden="true"></div>
  <header class="site-header">
    <div class="container">
      <a class="brand" href="../index.html">
        <img src="../assets/img/logo.png" alt="Digital Liberia logo" />
        <span class="brand-text"><strong>Digital Liberia</strong><span>Internship Program</span></span>
      </a>
      <label class="theme-switch" for="theme-toggle" title="Toggle light / dark mode"></label>
    </div>
  </header>
  <main class="form-shell">
    <div class="form-hero">
      <img src="../assets/img/logo.png" alt="Digital Liberia" />
      <h1><?= htmlspecialchars($title) ?></h1>
    </div>
    <div class="notice <?= $cls ?>"><?= $message ?></div>
    <div class="form-actions">
      <a class="btn btn-ghost btn-lg" href="../apply.html">← Back to Form</a>
      <a class="btn btn-primary btn-lg" href="../index.html">Return Home</a>
    </div>
  </main>
</body>
</html>
    <?php
    exit;
}

/* ---------- only accept POST ---------- */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_result('error', 'Method Not Allowed',
        'This endpoint only accepts form submissions from the Intern Bio-Data Form.');
}

/* ---------- server-side validation ---------- */

$required = [
    'first_name'          => 'First Name',
    'last_name'           => 'Last Name',
    'gender'              => 'Gender',
    'nationality'         => 'Nationality',
    'county_origin'       => 'County / District of Origin',
    'residential_address' => 'Residential Address',
    'phone'               => 'Phone Number',
    'email'               => 'Email Address',
    'ec_name'             => 'Emergency Contact Name',
    'ec_relationship'     => 'Emergency Contact Relationship',
    'ec_phone'            => 'Emergency Contact Phone',
    'education_level'     => 'Highest Level of Education',
    'institution_name'    => 'Institution Name',
    'program_major'       => 'Program / Major',
    'choice_1'            => '1st Choice Department',
    'applicant_initials'  => 'Applicant Initials',
    'applicant_signature' => 'Applicant Signature',
    'signature_date'      => 'Signature Date',
];

$errors = [];
foreach ($required as $key => $label) {
    if (field($key) === '') {
        $errors[] = htmlspecialchars($label);
    }
}

// Email sanity check.
$email = field('email');
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'a valid Email Address';
}

// Consent checkboxes must be ticked.
foreach (['agree_terms' => 'the Intern Agreement', 'certify_true' => 'the certification of truth', 'consent_data' => 'the Data Privacy Consent'] as $key => $label) {
    if (field($key) !== 'Yes') {
        $errors[] = 'consent to ' . htmlspecialchars($label);
    }
}

if (!empty($errors)) {
    render_result('error', 'Please Complete the Form',
        'The following required information is missing or invalid:<br><br>• '
        . implode('<br>• ', $errors)
        . '<br><br>Please go back and complete these fields.');
}

/* ---------- assemble the record ---------- */

$data = [
    'application_date'     => field('application_date') ?: null,
    'form_number'         => field('form_number'),
    // Section 1
    'first_name'          => field('first_name'),
    'middle_name'         => field('middle_name'),
    'last_name'           => field('last_name'),
    'gender'              => field('gender'),
    'dob_day'             => field('dob_day'),
    'dob_month'           => field('dob_month'),
    'dob_year'            => field('dob_year'),
    'nationality'         => field('nationality'),
    'county_origin'       => field('county_origin'),
    'residential_address' => field('residential_address'),
    'phone'               => field('phone'),
    'alt_phone'           => field('alt_phone'),
    'email'               => $email,
    'national_id'         => field('national_id'),
    'passport_number'     => field('passport_number'),
    // Section 2
    'ec_name'             => field('ec_name'),
    'ec_relationship'     => field('ec_relationship'),
    'ec_phone'            => field('ec_phone'),
    'ec_alt_phone'        => field('ec_alt_phone'),
    'ec_address'          => field('ec_address'),
    // Section 3
    'education_level'     => field('education_level'),
    'institution_name'    => field('institution_name'),
    'program_major'       => field('program_major'),
    'year_completed'      => field('year_completed'),
    'qualification'       => field('qualification'),
    'student_status'      => field('student_status'),
    'gpa'                 => field('gpa'),
    // Section 4
    'start_date'          => field('start_date') ?: null,
    'end_date'            => field('end_date') ?: null,
    'hours_per_week'      => field('hours_per_week'),
    'work_schedule'       => field('work_schedule'),
    'can_commute'         => field('can_commute'),
    'travel_time'         => field('travel_time'),
    // Section 5
    'choice_1'            => field('choice_1'),
    'choice_2'            => field('choice_2'),
    'choice_3'            => field('choice_3'),
    'areas_of_interest'   => multi('areas'),
    'other_area'          => field('other_area'),
    'reason_applying'     => field('reason_applying'),
    'career_goals'        => field('career_goals'),
    'expectations'        => field('expectations'),
    // Section 6
    'computer_skills'      => field('computer_skills'),
    'technical_skills'     => field('technical_skills'),
    'software_proficiency' => field('software_proficiency'),
    'communication_skills' => field('communication_skills'),
    'leadership_experience'=> field('leadership_experience'),
    'teamwork_experience'  => field('teamwork_experience'),
    'language_skills'      => field('language_skills'),
    'previous_internship'  => field('previous_internship'),
    'volunteer_experience' => field('volunteer_experience'),
    'certifications'       => field('certifications'),
    // Section 7
    'skill_word'          => field('skill_word'),
    'skill_graphic'       => field('skill_graphic'),
    'skill_programming'   => field('skill_programming'),
    'skill_database'      => field('skill_database'),
    'skill_networking'    => field('skill_networking'),
    // Section 8
    'own_laptop'          => field('own_laptop'),
    'own_desktop'         => field('own_desktop'),
    'own_smartphone'      => field('own_smartphone'),
    'reliable_internet'   => field('reliable_internet'),
    // Section 9
    'ref1_name'  => field('ref1_name'), 'ref1_title' => field('ref1_title'),
    'ref1_org'   => field('ref1_org'),  'ref1_phone' => field('ref1_phone'), 'ref1_email' => field('ref1_email'),
    'ref2_name'  => field('ref2_name'), 'ref2_title' => field('ref2_title'),
    'ref2_org'   => field('ref2_org'),  'ref2_phone' => field('ref2_phone'), 'ref2_email' => field('ref2_email'),
    // Section 10
    'needs_accommodation'   => field('needs_accommodation'),
    'accommodation_details' => field('accommodation_details'),
    // Section 11
    'linkedin'  => field('linkedin'), 'github' => field('github'),
    'portfolio' => field('portfolio'), 'facebook' => field('facebook'),
    // Section 12
    'documents_checklist' => multi('documents'),
    'additional_docs'     => field('additional_docs'),
    // Section 13 & 14
    'applicant_initials'  => field('applicant_initials'),
    'agree_terms'         => 'Yes',
    'certify_true'        => 'Yes',
    'consent_data'        => 'Yes',
    'applicant_signature' => field('applicant_signature'),
    'signature_date'      => field('signature_date') ?: null,
    // meta
    'photo_path'          => null,
    'submitted_at'        => date('Y-m-d H:i:s'),
];

/*
 * Normalise empty strings to NULL so typed columns (DATE, INT, ENUM …)
 * accept blank optional fields under MySQL strict mode. The meta keys
 * `submitted_at` (always set) and the consent flags ('Yes') are unaffected.
 */
$data = array_map(static fn ($v) => ($v === '' ? null : $v), $data);

/* ---------- optional file upload (passport photo) ---------- */

if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0775, true);
    }
    $ext  = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (in_array($ext, $allowed, true)) {
        $safe = 'photo_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], UPLOAD_DIR . '/' . $safe)) {
            $data['photo_path'] = 'uploads/' . $safe;
        }
    }
}

/* ---------- persist to MySQL ---------- */

try {
    $pdo = dl_db();

    $columns      = array_keys($data);
    $placeholders = array_map(static fn ($c) => ':' . $c, $columns);

    $sql = 'INSERT INTO internship_applications (' . implode(', ', $columns) . ') '
         . 'VALUES (' . implode(', ', $placeholders) . ')';

    $stmt = $pdo->prepare($sql);
    foreach ($data as $col => $val) {
        $stmt->bindValue(':' . $col, $val);
    }
    $stmt->execute();

    $appId = (int) $pdo->lastInsertId();

    render_result('success', 'Application Received',
        'Thank you, <strong>' . htmlspecialchars($data['first_name']) . '</strong>! '
        . 'Your Intern Bio-Data Form has been submitted successfully.<br><br>'
        . 'Your application reference is <strong>DL/IPF/001-' . str_pad((string) $appId, 5, '0', STR_PAD_LEFT) . '</strong>. '
        . 'Our team will review your information confidentially and contact you regarding the next steps.');
} catch (PDOException $e) {
    /*
     * Most likely cause during evaluation: the database / table has not
     * been built yet (see backend/DATABASE_TASK.md). We never leak the raw
     * DB error to the applicant.
     */
    error_log('[DL Internship] DB error: ' . $e->getMessage());

    render_result('error', 'Submission Could Not Be Saved',
        'We received your application but could not store it because the database '
        . 'is not available yet.<br><br>'
        . '<em>Developer note:</em> create the MySQL database and the '
        . '<code>internship_applications</code> table as specified in '
        . '<code>backend/DATABASE_TASK.md</code>, then update '
        . '<code>backend/config.php</code> with valid credentials.');
}
