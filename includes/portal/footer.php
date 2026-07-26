            </div>
        </div>
    </div>

    <script src="<?= e(url('assets/js/main.js')) ?>" defer></script>
    <script src="<?= e(url('assets/js/portal.js')) ?>" defer></script>
    <?php foreach ($page['scripts'] as $script): ?>
        <script src="<?= e($script) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
