<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

/**
 * Shared MySQL connection.
 */
function db(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($connection->connect_error) {
        http_response_code(500);
        exit('Database connection failed.');
    }

    $connection->set_charset('utf8mb4');

    return $connection;
}

/**
 * Fetch all rows as associative arrays.
 *
 * @return list<array<string, mixed>>
 */
function db_fetch_all(mysqli_result $result): array
{
    $rows = [];

    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

/**
 * Fetch a single row or null.
 *
 * @return array<string, mixed>|null
 */
function db_fetch_one(mysqli_result $result): ?array
{
    $row = $result->fetch_assoc();

    return $row ?: null;
}

/**
 * Fetch a user by primary key.
 *
 * @return array<string, mixed>|null
 */
function find_user_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    return db_fetch_one($stmt->get_result());
}

/**
 * Fetch all active doctors.
 *
 * @return list<array<string, mixed>>
 */
function find_doctors(): array
{
    $result = db()->query("SELECT id, full_name, email FROM users WHERE role = 'doctor' AND is_active = 1 ORDER BY full_name");

    return $result ? db_fetch_all($result) : [];
}

/**
 * Format a date for display.
 */
function format_date(?string $date): string
{
    if (!$date) {
        return '—';
    }

    $timestamp = strtotime($date);

    return $timestamp ? date('M j, Y', $timestamp) : e($date);
}

/**
 * Format a time for display.
 */
function format_time(?string $time): string
{
    if (!$time) {
        return '—';
    }

    $timestamp = strtotime($time);

    return $timestamp ? date('g:i A', $timestamp) : e($time);
}

/**
 * Render a status badge class suffix.
 */
function status_badge_class(string $status): string
{
    return match ($status) {
        'confirmed', 'completed', 'paid', 'dispensed' => 'badge--accent',
        'pending', 'partial', 'unpaid' => 'badge--warning',
        'cancelled' => '',
        default => '',
    };
}

/**
 * Human-readable status label.
 */
function format_status(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}

/**
 * @return list<array<string, mixed>>
 */
function find_patient_appointments(int $patientId): array
{
    $stmt = db()->prepare(
        'SELECT a.*, d.full_name AS doctor_name
         FROM appointments a
         JOIN users d ON d.id = a.doctor_id
         WHERE a.patient_id = ?
         ORDER BY a.scheduled_date DESC, a.scheduled_time DESC'
    );
    $stmt->bind_param('i', $patientId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_upcoming_appointments(int $patientId, int $limit = 5): array
{
    $stmt = db()->prepare(
        'SELECT a.*, d.full_name AS doctor_name
         FROM appointments a
         JOIN users d ON d.id = a.doctor_id
         WHERE a.patient_id = ?
           AND a.status IN (\'pending\', \'confirmed\', \'rescheduled\')
           AND a.scheduled_date >= CURDATE()
         ORDER BY a.scheduled_date ASC, a.scheduled_time ASC
         LIMIT ?'
    );
    $stmt->bind_param('ii', $patientId, $limit);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

function count_patient_appointments(int $patientId): int
{
    $stmt = db()->prepare('SELECT COUNT(*) AS total FROM appointments WHERE patient_id = ?');
    $stmt->bind_param('i', $patientId);
    $stmt->execute();
    $row = db_fetch_one($stmt->get_result());

    return (int) ($row['total'] ?? 0);
}

/**
 * @return list<array<string, mixed>>
 */
function find_patient_medical_records(int $patientId): array
{
    $stmt = db()->prepare(
        'SELECT mr.*, d.full_name AS doctor_name
         FROM medical_records mr
         JOIN users d ON d.id = mr.doctor_id
         WHERE mr.patient_id = ?
         ORDER BY mr.visit_date DESC'
    );
    $stmt->bind_param('i', $patientId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * Fetch a medical record by ID with no ownership check (IDOR at page level).
 *
 * @return array<string, mixed>|null
 */
function find_medical_record_by_id(int $recordId): ?array
{
    $stmt = db()->prepare(
        'SELECT mr.*, d.full_name AS doctor_name, p.full_name AS patient_name
         FROM medical_records mr
         JOIN users d ON d.id = mr.doctor_id
         JOIN users p ON p.id = mr.patient_id
         WHERE mr.id = ?
         LIMIT 1'
    );
    $stmt->bind_param('i', $recordId);
    $stmt->execute();

    return db_fetch_one($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_patient_lab_results(int $patientId): array
{
    $stmt = db()->prepare(
        'SELECT lr.*, req.full_name AS requested_by_name, up.full_name AS uploaded_by_name
         FROM lab_results lr
         JOIN users req ON req.id = lr.requested_by
         LEFT JOIN users up ON up.id = lr.uploaded_by
         WHERE lr.patient_id = ?
         ORDER BY lr.created_at DESC'
    );
    $stmt->bind_param('i', $patientId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_patient_prescriptions(int $patientId): array
{
    $stmt = db()->prepare(
        'SELECT pr.*, d.full_name AS doctor_name
         FROM prescriptions pr
         JOIN users d ON d.id = pr.doctor_id
         WHERE pr.patient_id = ?
         ORDER BY pr.created_at DESC'
    );
    $stmt->bind_param('i', $patientId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

function count_pending_prescriptions(int $patientId): int
{
    $stmt = db()->prepare("SELECT COUNT(*) AS total FROM prescriptions WHERE patient_id = ? AND status = 'pending'");
    $stmt->bind_param('i', $patientId);
    $stmt->execute();
    $row = db_fetch_one($stmt->get_result());

    return (int) ($row['total'] ?? 0);
}

/**
 * @return list<array<string, mixed>>
 */
function find_patient_billing(int $patientId): array
{
    $stmt = db()->prepare(
        'SELECT b.*, a.scheduled_date, a.scheduled_time
         FROM billing b
         LEFT JOIN appointments a ON a.id = b.appointment_id
         WHERE b.patient_id = ?
         ORDER BY b.created_at DESC'
    );
    $stmt->bind_param('i', $patientId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

function count_unpaid_bills(int $patientId): int
{
    $stmt = db()->prepare("SELECT COUNT(*) AS total FROM billing WHERE patient_id = ? AND status IN ('unpaid', 'partial')");
    $stmt->bind_param('i', $patientId);
    $stmt->execute();
    $row = db_fetch_one($stmt->get_result());

    return (int) ($row['total'] ?? 0);
}

/**
 * @return true|string
 */
function create_appointment(int $patientId, int $doctorId, string $date, string $time, string $reason, ?int $createdBy): bool|string
{
    $createdBy = $createdBy ?? $patientId;

    $stmt = db()->prepare(
        'INSERT INTO appointments (patient_id, doctor_id, scheduled_date, scheduled_time, status, reason, created_by)
         VALUES (?, ?, ?, ?, \'pending\', ?, ?)'
    );
    $stmt->bind_param('iisssi', $patientId, $doctorId, $date, $time, $reason, $createdBy);

    if (!$stmt->execute()) {
        return 'Unable to book appointment. Please try again.';
    }

    return true;
}

/**
 * Update patient profile fields. Address stored without sanitization (XSS vector).
 *
 * @param array<string, string> $data
 * @return true|string
 */
function update_patient_profile(int $patientId, array $data): bool|string
{
    $stmt = db()->prepare(
        'UPDATE users SET phone = ?, address = ?, emergency_contact = ?, emergency_phone = ? WHERE id = ? AND role = \'patient\''
    );
    $stmt->bind_param(
        'ssssi',
        $data['phone'],
        $data['address'],
        $data['emergency_contact'],
        $data['emergency_phone'],
        $patientId
    );

    if (!$stmt->execute()) {
        return 'Profile update failed.';
    }

    return true;
}

/**
 * Search patient records across EMR, prescriptions, and lab results.
 *
 * @return list<array<string, mixed>>
 */
function search_patient_records(int $patientId, string $query): array
{
    if ($query === '') {
        return [];
    }

    $like = '%' . $query . '%';
    $results = [];

    $stmt = db()->prepare(
        'SELECT \'medical_record\' AS result_type, mr.id, mr.visit_date AS sort_date, mr.diagnosis AS title, mr.chief_complaint AS summary
         FROM medical_records mr
         WHERE mr.patient_id = ?
           AND (mr.diagnosis LIKE ? OR mr.chief_complaint LIKE ? OR mr.treatment LIKE ? OR mr.notes LIKE ?)'
    );
    $stmt->bind_param('issss', $patientId, $like, $like, $like, $like);
    $stmt->execute();
    $results = array_merge($results, db_fetch_all($stmt->get_result()));

    $stmt = db()->prepare(
        'SELECT \'prescription\' AS result_type, pr.id, DATE(pr.created_at) AS sort_date, pr.medication AS title, pr.instructions AS summary
         FROM prescriptions pr
         WHERE pr.patient_id = ?
           AND (pr.medication LIKE ? OR pr.instructions LIKE ? OR pr.dosage LIKE ?)'
    );
    $stmt->bind_param('isss', $patientId, $like, $like, $like);
    $stmt->execute();
    $results = array_merge($results, db_fetch_all($stmt->get_result()));

    $stmt = db()->prepare(
        'SELECT \'lab_result\' AS result_type, lr.id, DATE(lr.created_at) AS sort_date, lr.test_name AS title, lr.result AS summary
         FROM lab_results lr
         WHERE lr.patient_id = ?
           AND (lr.test_name LIKE ? OR lr.result LIKE ?)'
    );
    $stmt->bind_param('iss', $patientId, $like, $like);
    $stmt->execute();
    $results = array_merge($results, db_fetch_all($stmt->get_result()));

    usort($results, static fn(array $a, array $b): int => strcmp((string) $b['sort_date'], (string) $a['sort_date']));

    return $results;
}

/**
 * @return list<array<string, mixed>>
 */
function find_users_by_role(string $role): array
{
    $stmt = db()->prepare('SELECT id, full_name, email, phone, role, is_active, created_at FROM users WHERE role = ? ORDER BY full_name');
    $stmt->bind_param('s', $role);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_all_patients(): array
{
    return find_users_by_role('patient');
}

/**
 * @return list<array<string, mixed>>
 */
function find_all_staff(): array
{
    $result = db()->query(
        "SELECT id, full_name, email, phone, role, is_active, created_at
         FROM users
         WHERE role != 'patient'
         ORDER BY role, full_name"
    );

    return $result ? db_fetch_all($result) : [];
}

function count_users_by_role(string $role): int
{
    $stmt = db()->prepare('SELECT COUNT(*) AS total FROM users WHERE role = ?');
    $stmt->bind_param('s', $role);
    $stmt->execute();
    $row = db_fetch_one($stmt->get_result());

    return (int) ($row['total'] ?? 0);
}

function delete_user(int $userId): bool
{
    $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $userId);

    return $stmt->execute();
}

/**
 * @return true|string
 */
function update_user_role(int $userId, string $role): bool|string
{
    $allowed = ['patient', 'doctor', 'nurse', 'receptionist', 'lab_staff', 'pharmacist', 'cashier', 'admin', 'dba'];

    if (!in_array($role, $allowed, true)) {
        return 'Invalid role selected.';
    }

    $stmt = db()->prepare('UPDATE users SET role = ? WHERE id = ?');
    $stmt->bind_param('si', $role, $userId);

    if (!$stmt->execute()) {
        return 'Role update failed.';
    }

    return true;
}

/**
 * @return list<array<string, mixed>>
 */
function find_audit_logs(int $limit = 100): array
{
    $stmt = db()->prepare(
        'SELECT al.*, u.full_name AS user_name
         FROM audit_logs al
         LEFT JOIN users u ON u.id = al.user_id
         ORDER BY al.created_at DESC
         LIMIT ?'
    );
    $stmt->bind_param('i', $limit);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_all_appointments(): array
{
    $result = db()->query(
        'SELECT a.*, p.full_name AS patient_name, d.full_name AS doctor_name
         FROM appointments a
         JOIN users p ON p.id = a.patient_id
         JOIN users d ON d.id = a.doctor_id
         ORDER BY a.scheduled_date DESC, a.scheduled_time DESC'
    );

    return $result ? db_fetch_all($result) : [];
}

/**
 * @return list<array<string, mixed>>
 */
function find_doctor_appointments(int $doctorId): array
{
    $stmt = db()->prepare(
        'SELECT a.*, p.full_name AS patient_name
         FROM appointments a
         JOIN users p ON p.id = a.patient_id
         WHERE a.doctor_id = ?
         ORDER BY a.scheduled_date DESC, a.scheduled_time DESC'
    );
    $stmt->bind_param('i', $doctorId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_doctor_patients(int $doctorId): array
{
    $stmt = db()->prepare(
        'SELECT DISTINCT u.id, u.full_name, u.email, u.phone
         FROM users u
         JOIN appointments a ON a.patient_id = u.id
         WHERE a.doctor_id = ? AND u.role = \'patient\'
         ORDER BY u.full_name'
    );
    $stmt->bind_param('i', $doctorId);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return true|string
 */
function create_medical_record(int $patientId, int $doctorId, string $visitDate, string $complaint, string $diagnosis, string $treatment, string $notes): bool|string
{
    $stmt = db()->prepare(
        'INSERT INTO medical_records (patient_id, doctor_id, visit_date, chief_complaint, diagnosis, treatment, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('iisssss', $patientId, $doctorId, $visitDate, $complaint, $diagnosis, $treatment, $notes);

    if (!$stmt->execute()) {
        return 'Unable to save medical record.';
    }

    return true;
}

/**
 * @return true|string
 */
function create_prescription(int $recordId, int $patientId, int $doctorId, string $medication, string $dosage, string $instructions): bool|string
{
    $stmt = db()->prepare(
        'INSERT INTO prescriptions (record_id, patient_id, doctor_id, medication, dosage, instructions, status)
         VALUES (?, ?, ?, ?, ?, ?, \'pending\')'
    );
    $stmt->bind_param('iiisss', $recordId, $patientId, $doctorId, $medication, $dosage, $instructions);

    if (!$stmt->execute()) {
        return 'Unable to create prescription.';
    }

    return true;
}

/**
 * @return true|string
 */
function create_lab_request(int $patientId, int $requestedBy, string $testName): bool|string
{
    $stmt = db()->prepare(
        'INSERT INTO lab_results (patient_id, requested_by, test_name, status)
         VALUES (?, ?, ?, \'pending\')'
    );
    $stmt->bind_param('iis', $patientId, $requestedBy, $testName);

    if (!$stmt->execute()) {
        return 'Unable to request lab test.';
    }

    return true;
}

/**
 * @return list<array<string, mixed>>
 */
function find_pending_lab_requests(): array
{
    $result = db()->query(
        'SELECT lr.*, p.full_name AS patient_name, req.full_name AS requested_by_name
         FROM lab_results lr
         JOIN users p ON p.id = lr.patient_id
         JOIN users req ON req.id = lr.requested_by
         WHERE lr.status = \'pending\'
         ORDER BY lr.created_at ASC'
    );

    return $result ? db_fetch_all($result) : [];
}

/**
 * @return true|string
 */
function upload_lab_result(int $labId, int $uploadedBy, string $result): bool|string
{
    $stmt = db()->prepare(
        'UPDATE lab_results SET result = ?, uploaded_by = ?, status = \'completed\' WHERE id = ?'
    );
    $stmt->bind_param('sii', $result, $uploadedBy, $labId);

    if (!$stmt->execute()) {
        return 'Unable to upload lab result.';
    }

    return true;
}

/**
 * @return array<string, mixed>|null
 */
function find_lab_result_by_id(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT lr.*, p.full_name AS patient_name
         FROM lab_results lr
         JOIN users p ON p.id = lr.patient_id
         WHERE lr.id = ?
         LIMIT 1'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();

    return db_fetch_one($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function find_pending_prescriptions_queue(): array
{
    $result = db()->query(
        'SELECT pr.*, p.full_name AS patient_name, d.full_name AS doctor_name
         FROM prescriptions pr
         JOIN users p ON p.id = pr.patient_id
         JOIN users d ON d.id = pr.doctor_id
         WHERE pr.status = \'pending\'
         ORDER BY pr.created_at ASC'
    );

    return $result ? db_fetch_all($result) : [];
}

/**
 * @return array<string, mixed>|null
 */
function find_prescription_by_id(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT pr.*, p.full_name AS patient_name, d.full_name AS doctor_name
         FROM prescriptions pr
         JOIN users p ON p.id = pr.patient_id
         JOIN users d ON d.id = pr.doctor_id
         WHERE pr.id = ?
         LIMIT 1'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();

    return db_fetch_one($stmt->get_result());
}

/**
 * @return true|string
 */
function verify_prescription(int $prescriptionId): bool|string
{
    $stmt = db()->prepare("UPDATE prescriptions SET status = 'dispensed' WHERE id = ?");
    $stmt->bind_param('i', $prescriptionId);

    if (!$stmt->execute()) {
        return 'Verification failed.';
    }

    return true;
}

/**
 * @return true|string
 */
function record_vitals(int $patientId, int $recordedBy, array $data): bool|string
{
    $stmt = db()->prepare(
        'INSERT INTO vitals (patient_id, recorded_by, blood_pressure, heart_rate, temperature, weight, height, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $bp = $data['blood_pressure'];
    $hr = (int) $data['heart_rate'];
    $temp = (float) $data['temperature'];
    $weight = (float) $data['weight'];
    $height = (float) $data['height'];
    $notes = $data['notes'];
    $stmt->bind_param('iisiddds', $patientId, $recordedBy, $bp, $hr, $temp, $weight, $height, $notes);

    if (!$stmt->execute()) {
        return 'Unable to record vitals.';
    }

    return true;
}

/**
 * @return list<array<string, mixed>>
 */
function find_recent_vitals(int $limit = 20): array
{
    $stmt = db()->prepare(
        'SELECT v.*, p.full_name AS patient_name, r.full_name AS recorded_by_name
         FROM vitals v
         JOIN users p ON p.id = v.patient_id
         JOIN users r ON r.id = v.recorded_by
         ORDER BY v.recorded_at DESC
         LIMIT ?'
    );
    $stmt->bind_param('i', $limit);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return list<array<string, mixed>>
 */
function search_patients(string $query): array
{
    if ($query === '') {
        return [];
    }

    $like = '%' . $query . '%';
    $stmt = db()->prepare(
        "SELECT id, full_name, email, phone, date_of_birth
         FROM users
         WHERE role = 'patient'
           AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)
         ORDER BY full_name
         LIMIT 50"
    );
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();

    return db_fetch_all($stmt->get_result());
}

/**
 * @return true|string
 */
function register_patient_staff(array $data): bool|string
{
    $conn = db();
    $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->bind_param('s', $data['email']);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        return 'An account with this email already exists.';
    }

    $fullName = trim($data['full_name']);
    $password = $data['password'];
    $phone = $data['phone'];
    $dob = $data['date_of_birth'];
    $role = 'patient';

    $stmt = $conn->prepare(
        'INSERT INTO users (full_name, email, password, phone, date_of_birth, role) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssss', $fullName, $data['email'], $password, $phone, $dob, $role);

    if (!$stmt->execute()) {
        return 'Registration failed.';
    }

    return true;
}

/**
 * @return true|string
 */
function update_patient_staff(int $patientId, array $data): bool|string
{
    $stmt = db()->prepare(
        'UPDATE users SET phone = ?, address = ?, emergency_contact = ?, emergency_phone = ? WHERE id = ? AND role = \'patient\''
    );
    $stmt->bind_param(
        'ssssi',
        $data['phone'],
        $data['address'],
        $data['emergency_contact'],
        $data['emergency_phone'],
        $patientId
    );

    if (!$stmt->execute()) {
        return 'Update failed.';
    }

    return true;
}

/**
 * @return array<string, mixed>|null
 */
function find_billing_by_id(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT b.*, p.full_name AS patient_name, a.scheduled_date, a.scheduled_time
         FROM billing b
         JOIN users p ON p.id = b.patient_id
         LEFT JOIN appointments a ON a.id = b.appointment_id
         WHERE b.id = ?
         LIMIT 1'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();

    return db_fetch_one($stmt->get_result());
}

/**
 * @return true|string
 */
function process_billing_payment(int $billingId, int $processedBy, string $status): bool|string
{
    $stmt = db()->prepare('UPDATE billing SET status = ?, processed_by = ? WHERE id = ?');
    $stmt->bind_param('sii', $status, $processedBy, $billingId);

    if (!$stmt->execute()) {
        return 'Payment processing failed.';
    }

    return true;
}

/**
 * @return list<array<string, mixed>>
 */
function find_unpaid_billing_all(): array
{
    $result = db()->query(
        "SELECT b.*, p.full_name AS patient_name
         FROM billing b
         JOIN users p ON p.id = b.patient_id
         WHERE b.status IN ('unpaid', 'partial')
         ORDER BY b.created_at ASC"
    );

    return $result ? db_fetch_all($result) : [];
}

function format_currency(float|string $amount): string
{
    return '₱' . number_format((float) $amount, 2);
}
