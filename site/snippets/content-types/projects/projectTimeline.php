<?php

/**
 * Projektschritte (Design System, ProjectSteps): senkrechte Folge, neuester
 * Schritt oben und gefüllt. Jeder Schritt ist eine Karte ohne Bild mit
 * Statuswechsel in der Meta-Zeile.
 *
 * @var \Kirby\Cms\Pages|\Kirby\Cms\Field $project_steps
 */
?>
<?php if ($project_steps && count($project_steps) > 0) : ?>
<ol class="c-steps">
    <?php $first = true; ?>
    <?php foreach ($project_steps as $project_step) : ?>
  <li class="c-steps__item"<?= $first ? ' aria-current="step"' : '' ?>>
    <span class="c-steps__dot" aria-hidden="true"><?php snippet('utilities/icon', ['name' => $first ? 'lightbulb' : 'check', 'size' => 18]) ?></span>
        <?php snippet('content-types/projects/projectStepCard', ['project_step' => $project_step, 'project' => $project_step->parent(), 'context' => 'timeline', 'tag' => 'div']) ?>
  </li>
        <?php $first = false; ?>
    <?php endforeach ?>
</ol>
<?php else : ?>
<p class="type-text">Noch keine Projektschritte vorhanden.</p>
<?php endif ?>
