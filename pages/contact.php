<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

$page = [
    'title'       => 'Contact Us',
    'description' => 'Contact MediCore Health Center — location, hours, phone, and appointment inquiries.',
    'active_nav'  => 'contact',
];

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-header page-header--compact">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
            <li>Contact</li>
        </ul>
        <h1>Contact Us</h1>
        <p>We're here to help with appointments, billing questions, and general inquiries.</p>
    </div>
</header>

<section class="section">
    <div class="container contact-grid">
        <div>
            <h2>Get in Touch</h2>
            <p class="text-muted" style="margin-bottom: var(--space-8);">
                Visit us during operating hours or reach out through any of the channels below.
            </p>

            <div class="contact-info-item">
                <div class="contact-info-item__icon"><?= icon('map-pin', ['size' => 20]) ?></div>
                <div>
                    <strong>Address</strong>
                    <p class="text-muted" style="font-size: var(--text-sm); margin: 0;"><?= e(APP_ADDRESS) ?></p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-item__icon"><?= icon('phone', ['size' => 20]) ?></div>
                <div>
                    <strong>Phone</strong>
                    <p class="text-muted" style="font-size: var(--text-sm); margin: 0;">
                        Main: <a href="tel:0288882400"><?= e(APP_PHONE) ?></a><br>
                        Emergency: <a href="tel:0288889111"><?= e(APP_EMERGENCY) ?></a>
                    </p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-item__icon"><?= icon('mail', ['size' => 20]) ?></div>
                <div>
                    <strong>Email</strong>
                    <p class="text-muted" style="font-size: var(--text-sm); margin: 0;">
                        <a href="mailto:<?= e(APP_EMAIL) ?>"><?= e(APP_EMAIL) ?></a>
                    </p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-info-item__icon"><?= icon('clock', ['size' => 20]) ?></div>
                <div>
                    <strong>Clinic Hours</strong>
                    <table class="hours-table" style="margin-top: var(--space-2);">
                        <tr><td>Monday – Saturday</td><td>7:00 AM – 8:00 PM</td></tr>
                        <tr><td>Sunday</td><td>8:00 AM – 12:00 PM</td></tr>
                        <tr><td>Laboratory</td><td>6:30 AM – 5:00 PM</td></tr>
                        <tr><td>Pharmacy</td><td>8:00 AM – 7:00 PM</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-2);">Send a Message</h2>
            <p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-6);">
                For non-urgent inquiries. For emergencies, call <?= e(APP_EMERGENCY) ?> immediately.
            </p>

            <form action="#" method="post">
                <div class="form-row form-row--2">
                    <div class="form-group">
                        <label class="form-label" for="first-name">First Name</label>
                        <input class="form-input" type="text" id="first-name" name="first_name" required autocomplete="given-name">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last-name">Last Name</label>
                        <input class="form-input" type="text" id="last-name" name="last_name" required autocomplete="family-name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-input" type="email" id="email" name="email" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Subject</label>
                    <select class="form-select" id="subject" name="subject" required>
                        <option value="">Select a topic</option>
                        <option value="appointment">Appointment Inquiry</option>
                        <option value="billing">Billing Question</option>
                        <option value="records">Medical Records Request</option>
                        <option value="insurance">Insurance / HMO Verification</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Message</label>
                    <textarea class="form-textarea" id="message" name="message" required placeholder="How can we help you?"></textarea>
                </div>

                <button class="btn btn--primary" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
