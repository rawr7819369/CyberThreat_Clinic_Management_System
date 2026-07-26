<?php

declare(strict_types=1);

$page = [
    'title'      => 'Book Appointment',
    'portal_nav' => 'book',
];

require __DIR__ . '/_bootstrap.php';

$error = '';
$doctors = find_doctors();
$patientId = $currentUser ? (int) $currentUser['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int) ($_POST['doctor_id'] ?? 0);
    $date = trim($_POST['scheduled_date'] ?? '');
    $time = trim($_POST['scheduled_time'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $postPatientId = (int) ($_POST['patient_id'] ?? $patientId);

    if ($postPatientId <= 0) {
        $error = 'Patient account required. Please sign in first.';
    } elseif ($doctorId <= 0 || $date === '' || $time === '' || $reason === '') {
        $error = 'Please complete all appointment fields.';
    } else {
        $result = create_appointment($postPatientId, $doctorId, $date, $time, $reason, $patientId ?: null);

        if ($result === true) {
            audit_log('BOOK_APPOINTMENT', 'appointments', $postPatientId);
            flash_set('success', 'Appointment request submitted. A receptionist will confirm shortly.');
            redirect(patient_url('appointments.php?patient_id=' . $postPatientId));
        }

        $error = is_string($result) ? $result : 'Booking failed.';
    }
}
?>

<?php if ($error !== ''): ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<?= flash_render() ?>

<div class="card" style="max-width: 40rem;">
    <h2 style="margin-top: 0; font-size: var(--text-xl);">Schedule a Consultation</h2>
    <p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
        Select a physician and preferred date. Appointments are subject to availability confirmation.
    </p>

    <?php if (!$currentUser): ?>
        <div class="alert alert--error" role="alert" style="margin-bottom: var(--space-6);">
            You are not signed in. Appointments can still be submitted if a patient ID is provided.
            <a href="<?= e(url('login.php')) ?>">Sign in</a>
        </div>
    <?php endif; ?>

    <form action="<?= e(patient_url('book_appointment.php')) ?>" method="post">
        <?php if ($currentUser): ?>
            <input type="hidden" name="patient_id" value="<?= $patientId ?>">
        <?php else: ?>
            <div class="form-group">
                <label class="form-label" for="patient-id">Patient ID</label>
                <input class="form-input" type="number" id="patient-id" name="patient_id" min="1" required>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label class="form-label" for="doctor-id">Physician</label>
            <select class="form-select" id="doctor-id" name="doctor_id" required>
                <option value="">Select a doctor</option>
                <?php foreach ($doctors as $doctor): ?>
                    <option value="<?= (int) $doctor['id'] ?>" <?= (int) ($_POST['doctor_id'] ?? 0) === (int) $doctor['id'] ? 'selected' : '' ?>>
                        <?= e($doctor['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row form-row--2">
            <div class="form-group">
                <label class="form-label" for="scheduled-date">Preferred Date</label>
                <input class="form-input" type="date" id="scheduled-date" name="scheduled_date" required
                       min="<?= date('Y-m-d') ?>"
                       value="<?= e($_POST['scheduled_date'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="scheduled-time">Preferred Time</label>
                <input class="form-input" type="time" id="scheduled-time" name="scheduled_time" required
                       value="<?= e($_POST['scheduled_time'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="reason">Reason for Visit</label>
            <textarea class="form-textarea" id="reason" name="reason" rows="3" required
                      placeholder="Describe your symptoms or reason for consultation"><?= e($_POST['reason'] ?? '') ?></textarea>
        </div>

        <button class="btn btn--primary" type="submit">Submit Appointment Request</button>
    </form>
</div>

<?php require dirname(__DIR__) . '/includes/portal/footer.php'; ?>
