<section id="events" class="events-section section-anchor" aria-labelledby="events-title">
  <div class="content-wrap">
    <p class="eyebrow">Explore Innovation Week</p>
    <h2 id="events-title" class="display-heading">Events &amp; competitions</h2>
    <p class="section-intro">Choose an event to see its current guideline status.</p>
    <div id="event-grid" class="event-grid" aria-live="polite">
      <?php foreach ($competitionCards as $competition): ?>
        <article class="event-card">
          <h3><?= e($competition['name']) ?></h3>
          <p><?= $competition['formUrl'] === null && $competition['embedUrl'] === null ? 'Guidelines in preparation' : 'Registration is available' ?></p>
          <button class="text-action competition-action" type="button" data-competition-name="<?= e($competition['name']) ?>">
            <?= $competition['formUrl'] === null && $competition['embedUrl'] === null ? 'View status →' : 'Details &amp; registration →' ?>
          </button>
          <template class="registration-details-template"><?php require dirname(__DIR__) . '/partials/google-form-embed.php'; ?></template>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
