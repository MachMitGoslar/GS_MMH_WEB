<?php
/**
* Team Gallery Section Component
* @var \Kirby\Cms\Collection $teamMembers
* @var string $title
* @var string $subtitle
*/

if (!isset($teamMembers) || $teamMembers->count() === 0) {
    return;
}
?>

<section class="c-teamGallery l-stack">
  <?php if (isset($title) || isset($subtitle)) : ?>
    <div class="c-teamGallery__head">
      <?php if (isset($title)) : ?>
        <h2 class="type-headline-big"><?= $title ?></h2>
      <?php endif ?>
      <?php if (isset($subtitle)) : ?>
        <p class="type-text"><?= $subtitle ?></p>
      <?php endif ?>
    </div>
  <?php endif ?>

  <div class="team-grid l-grid">
    <?php foreach ($teamMembers as $member) : ?>
        <?= snippet('content-types/team/teamMemberCard', ['teamMember' => $member]) ?>
    <?php endforeach ?>
  </div>
</section>