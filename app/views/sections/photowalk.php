<?php if ($photoWalk !== null): ?>
  <section id="photowalk-guidelines" class="photowalk-section section-anchor" aria-labelledby="photowalk-title">
    <div class="content-wrap">
      <a class="photowalk-back" href="#events">← All guidelines</a>
      <header class="photowalk-header">
        <p class="eyebrow">PhotoWalk Introduction</p>
        <h2 id="photowalk-title" class="display-heading red-heading">PhotoWalk</h2>
        <p class="photowalk-description"><?= e($photoWalk['description']) ?></p>
      </header>

      <div class="photowalk-layout">
        <div class="photowalk-rule-groups">
          <section class="photowalk-panel" aria-labelledby="photowalk-general-title">
            <h3 id="photowalk-general-title">General Guidelines</h3>
            <ol>
              <?php foreach ($photoWalkGuidelines['general'] as $rule): ?>
                <li><?= e($rule) ?></li>
              <?php endforeach; ?>
            </ol>
          </section>

          <section class="photowalk-panel" aria-labelledby="photowalk-equipment-title">
            <h3 id="photowalk-equipment-title">Equipment and Submission</h3>
            <ol>
              <?php foreach ($photoWalkGuidelines['equipment_submission'] as $rule): ?>
                <li><?= e($rule) ?></li>
              <?php endforeach; ?>
            </ol>
          </section>

          <section class="photowalk-panel" aria-labelledby="photowalk-conduct-title">
            <h3 id="photowalk-conduct-title">Conduct of the Contest</h3>
            <ol>
              <?php foreach ($photoWalkGuidelines['conduct'] as $rule): ?>
                <li><?= e($rule) ?></li>
              <?php endforeach; ?>
            </ol>
          </section>
        </div>

        <section class="photowalk-panel photowalk-rubric-panel" aria-labelledby="photowalk-rubric-title">
          <h3 id="photowalk-rubric-title">Judging Rubrics</h3>
          <div class="rubric-table-wrap">
            <table class="rubric-table">
              <thead><tr><th scope="col">Criteria</th><th scope="col">Description</th><th scope="col">Weight</th></tr></thead>
              <tbody>
                <?php foreach ($photoWalkGuidelines['rubric'] as $row): ?>
                  <tr<?= $row['criteria'] === 'TOTAL' ? ' class="rubric-total"' : '' ?>>
                    <th scope="row" data-label="Criteria"><?= e($row['criteria']) ?></th>
                    <td data-label="Description"><?= e($row['description']) ?></td>
                    <td data-label="Weight"><?= e($row['weight']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <aside class="photowalk-registration" aria-labelledby="photowalk-register-title">
        <div><p class="eyebrow">Ready to join?</p><h3 id="photowalk-register-title">Register for PhotoWalk</h3></div>
        <?php $competition = $photoWalk; $registrationLabel = 'Register Now'; require dirname(__DIR__) . '/partials/google-form-embed.php'; ?>
      </aside>
    </div>
  </section>
<?php endif; ?>
