<div class="registration-details">
  <?php if ($competition['embedUrl'] !== null): ?>
    <div class="form-embed">
      <iframe
        src="<?= e($competition['embedUrl']) ?>"
        title="<?= e($competition['name']) ?> Google registration form"
        loading="lazy"
        referrerpolicy="strict-origin-when-cross-origin"
      ></iframe>
    </div>
  <?php endif; ?>

  <?php $externalFormUrl = $competition['formUrl'] ?? $competition['embedUrl']; ?>
  <?php if ($externalFormUrl !== null): ?>
    <a class="button button-red form-external-link" href="<?= e($externalFormUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($registrationLabel ?? 'Open registration form in a new tab') ?></a>
  <?php else: ?>
    <p class="form-status">Registration form link will be added when it is available.</p>
  <?php endif; ?>
</div>
