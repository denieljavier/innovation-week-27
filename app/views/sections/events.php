<section id="events" class="events-section section-anchor" aria-labelledby="events-title">
  <div class="content-wrap">
    <p class="eyebrow">Explore Innovation Week</p>
    <h2 id="events-title" class="display-heading">Events &amp; competitions</h2>
    <p class="section-intro">Choose an event to see its current guideline status.</p>
    <div id="event-grid" class="event-grid" aria-live="polite">
      <?php foreach ($competitionCards as $competition): ?>
        <article class="event-card">
          <h3><?= e($competition['name']) ?></h3>
          <?php if ($competition['description'] !== ''): ?>
            <p><?= e($competition['description']) ?></p>
          <?php else: ?>
            <p><?= $competition['formUrl'] === null && $competition['embedUrl'] === null ? 'Guidelines in preparation' : 'Registration is available' ?></p>
          <?php endif; ?>
          <?php if ($competition['name'] === 'PhotoWalk'): ?>
            <a class="text-action" href="#photowalk-guidelines">View Guidelines →</a>
          <?php else: ?>
            <button class="text-action competition-action" type="button" data-competition-name="<?= e($competition['name']) ?>">
              <?= $competition['formUrl'] === null && $competition['embedUrl'] === null ? 'View status →' : 'Details &amp; registration →' ?>
            </button>
            <template class="registration-details-template"><?php require dirname(__DIR__) . '/partials/google-form-embed.php'; ?></template>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
