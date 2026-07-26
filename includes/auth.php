<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

/**
 * Start a PHP session if one is not already active.
 */
function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * @return array<string, mixed>|null
 */
function current_user(): ?array
{
    start_session();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    return find_user_by_id((int) $_SESSION['user_id']);
}

/**
 * Persist authenticated user in session.
 *
 * Intentionally does NOT call session_regenerate_id() — insecure session (vuln #9).
 *
 * @param array<string, mixed> $user
 */
function login_user(array $user): void
{
    start_session();

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = (string) $user['full_name'];
    $_SESSION['user_email'] = (string) $user['email'];
    $_SESSION['user_role'] = (string) $user['role'];
}

function logout_user(): void
{
    start_session();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}

/**
 * Patient login using raw SQL concatenation.
 *
 * Intentional SQL injection vulnerability (vuln #1).
 *
 * @return array<string, mixed>|null
 */
function authenticate_patient(string $email, string $password): ?array
{
    $conn = db();

    // VULNERABLE: user input concatenated directly into SQL
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password' AND role = 'patient' LIMIT 1";
    $result = $conn->query($query);

    if (!$result || $result->num_rows === 0) {
        return null;
    }

    return db_fetch_one($result);
}

/**
 * Register a new patient account.
 *
 * Passwords stored as plaintext (vuln #8).
 */
function register_patient(array $data): bool|string
{
    $conn = db();

    $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->bind_param('s', $data['email']);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        return 'An account with this email already exists.';
    }

    $fullName = trim($data['first_name'] . ' ' . $data['last_name']);
    $password = $data['password'];
    $phone = $data['phone'];
    $dob = $data['date_of_birth'];
    $role = 'patient';

    $stmt = $conn->prepare(
        'INSERT INTO users (full_name, email, password, phone, date_of_birth, role) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssss', $fullName, $data['email'], $password, $phone, $dob, $role);

    if (!$stmt->execute()) {
        return 'Registration failed. Please try again.';
    }

    return true;
}

/**
 * Resolve patient ID from query string without ownership validation.
 *
 * Intentional IDOR helper (vuln #4) — returns any patient ID from the URL.
 */
function request_patient_id(): int
{
    start_session();

    if (isset($_GET['patient_id'])) {
        return (int) $_GET['patient_id'];
    }

    if (isset($_GET['id']) && str_contains($_SERVER['SCRIPT_NAME'] ?? '', 'profile.php')) {
        return (int) $_GET['id'];
    }

    $user = current_user();

    return $user ? (int) $user['id'] : 0;
}

/**
 * Redirect helper.
 */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/**
 * Staff login using raw SQL concatenation (vuln #1).
 *
 * @return array<string, mixed>|null
 */
function authenticate_staff(string $email, string $password): ?array
{
    $conn = db();

    // VULNERABLE: credentials concatenated into SQL
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password' LIMIT 1";
    $result = $conn->query($query);

    if (!$result || $result->num_rows === 0) {
        return null;
    }

    $user = db_fetch_one($result);

    if (!$user || $user['role'] === 'patient') {
        return null;
    }

    return $user;
}

/**
 * Map staff role to portal dashboard URL.
 */
function staff_portal_home(string $role): string
{
    return match ($role) {
        'doctor'       => portal_url('doctor', 'dashboard.php'),
        'nurse'        => portal_url('nurse', 'dashboard.php'),
        'receptionist' => portal_url('receptionist', 'dashboard.php'),
        'lab_staff'    => portal_url('lab', 'dashboard.php'),
        'pharmacist'   => portal_url('pharmacy', 'dashboard.php'),
        'cashier'      => portal_url('cashier', 'dashboard.php'),
        'admin'        => portal_url('admin', 'dashboard.php'),
        default        => url('staff_login.php'),
    };
}

/**
 * Authenticate staff and persist session.
 *
 * VULNERABLE: selected role from the login form overrides the database role (vuln #6).
 */
function login_staff(string $email, string $password, string $selectedRole): bool
{
    $user = authenticate_staff($email, $password);

    if (!$user) {
        return false;
    }

    login_user($user);

    // VULNERABLE: session role comes from the form, not the verified DB record
    $_SESSION['user_role'] = $selectedRole;

    audit_log('STAFF_LOGIN', 'users', (int) $user['id']);

    return true;
}

/**
 * Active session role (may differ from DB after privilege escalation).
 */
function session_role(): string
{
    start_session();

    return (string) ($_SESSION['user_role'] ?? '');
}

/**
 * Resolve an entity ID from the query string without authorization checks (IDOR helper).
 */
function request_entity_id(string $param = 'id'): int
{
    if (isset($_GET[$param])) {
        return (int) $_GET[$param];
    }

    return 0;
}
