<?php
// Shows one-time success / error messages set with flash_set().
$alerts = array_filter([
    'success' => flash_get('success'),
    'error'   => flash_get('error'),
]);
if (!$alerts) return;
?>
<style>
    .alert { max-width: 640px; margin: var(--space-md) auto 0; padding: 0.75rem 1rem;
             border-radius: var(--radius-md); font-size: 0.92rem; border: 1px solid; }
    .alert--success { background: #EAF6EE; border-color: var(--color-success); color: #1d6a36; }
    .alert--error   { background: #FCEDEC; border-color: var(--color-danger);  color: var(--color-danger); }
</style>
<div class="container">
    <?php foreach ($alerts as $type => $message): ?>
        <div class="alert alert--<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
            <?= e((string) $message) ?>
        </div>
    <?php endforeach; ?>
</div>
