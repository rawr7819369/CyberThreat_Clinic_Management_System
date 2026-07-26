    </main>

    <?php if (($page['layout'] ?? 'public') === 'public'): ?>
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-brand">
                        <a class="site-logo" href="<?= e(url('index.php')) ?>">
                            <span class="site-logo__mark" aria-hidden="true"><?= icon('heart-pulse', ['size' => 18]) ?></span>
                            <span>MediCore</span>
                        </a>
                        <p>
                            Integrated outpatient care with connected workflows for patients,
                            clinical staff, and administration — from appointment to discharge.
                        </p>
                    </div>

                    <div>
                        <h3 class="footer-heading">Patient Care</h3>
                        <ul class="footer-links">
                            <li><a href="<?= e(url('pages/services.php')) ?>">Medical Services</a></li>
                            <li><a href="<?= e(url('pages/how-it-works.php')) ?>">Patient Journey</a></li>
                            <li><a href="<?= e(url('pages/doctors.php')) ?>">Find a Doctor</a></li>
                            <li><a href="<?= e(url('register.php')) ?>">Create Account</a></li>
                            <li><a href="<?= e(url('pages/faq.php')) ?>">FAQ</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="footer-heading">Departments</h3>
                        <ul class="footer-links">
                            <li><a href="<?= e(url('pages/departments.php')) ?>">General Medicine</a></li>
                            <li><a href="<?= e(url('pages/departments.php')) ?>">Laboratory</a></li>
                            <li><a href="<?= e(url('pages/departments.php')) ?>">Pharmacy</a></li>
                            <li><a href="<?= e(url('pages/departments.php')) ?>">Billing &amp; Cashier</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="footer-heading">Contact</h3>
                        <ul class="footer-links">
                            <li><a href="tel:<?= e(preg_replace('/\D/', '', APP_PHONE)) ?>"><?= e(APP_PHONE) ?></a></li>
                            <li><a href="mailto:<?= e(APP_EMAIL) ?>"><?= e(APP_EMAIL) ?></a></li>
                            <li><?= e(APP_ADDRESS) ?></li>
                            <li>Mon–Sat: 7:00 AM – 8:00 PM</li>
                        </ul>
                    </div>
                </div>

                <div class="footer-bottom">
                    <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</span>
                    <span class="footer-emergency">
                        Emergency: <?= e(APP_EMERGENCY) ?>
                    </span>
                </div>
            </div>
        </footer>
    <?php endif; ?>

    <script src="<?= e(url('assets/js/main.js')) ?>" defer></script>
    <?php foreach ($page['scripts'] ?? [] as $script): ?>
        <script src="<?= e($script) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
