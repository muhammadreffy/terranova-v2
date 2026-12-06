<?php

declare(strict_types=1);

// Template bagian bawah halaman (footer opsional dan pemanggilan file JavaScript).

$shouldShowFooter = isset($showFooter) ? (bool) $showFooter : empty($hideFooter);
?>
    </main>

    <?php if ($shouldShowFooter): ?>
        <?php require __DIR__ . '/../partials/footer-content.php'; ?>
    <?php endif; ?>

    <script src="/assets/js/app.js" defer></script>

    <?php if (!empty($pageScripts) && is_array($pageScripts)): ?>
        <?php foreach ($pageScripts as $scriptPath): ?>
            <script src="<?= e($scriptPath) ?>" defer></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>
