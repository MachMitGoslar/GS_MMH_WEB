<?php

/**
* @var \Kirby\Cms\Site $site
* @var \Kirby\Cms\Page $page
*/
?>
<?php $teamMembers = $page->team()->toPages(); ?>
<?php $projectColor = $page->projectColor(); ?>
<?php $projectAccents = $page->useProjectAccents(); ?>
<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>
<?php if ($projectColor) : ?>
<style>
  :root {
    --color-project: <?= $projectColor['bg'] ?>;
    --color-project-on: <?= $projectColor['on'] ?>;
    --color-project-ink: <?= $projectColor['ink'] ?>;
  }
</style>
<?php endif ?>
  <main class="l-page<?= $projectAccents ? ' has-project-accent' : '' ?>" data-template="detail">
    <?php snippet('layout/page-head', [
        'title' => $page->headline()->or($page->title()),
        'subtitle' => $page->subheadline()->isNotEmpty() ? $page->subheadline() : null,
        'after' => function () use ($page, $site, $teamMembers, $projectAccents) {
                ?>
                <?php $themePages = $page->themePages(); ?>
                <?php if ($themePages->isNotEmpty()) : ?>
            <p class="c-page-title__group" aria-label="Themenfelder">
                    <?php foreach ($themePages as $theme) : ?>
                        <?php snippet('utilities/button', [
                        'label' => $theme->title()->html(),
                        'href' => $theme->url(),
                        'variant' => 'secondary',
                        'size' => 'small',
                        'class' => 'project-topic-chip',
                ]) ?>
                    <?php endforeach ?>
            </p>
                <?php endif ?>

                <?php $projectTags = $page->tagList(); ?>
                <?php if (!empty($projectTags)) : ?>
                    <?php $projectsPage = $site->find('projects'); ?>
            <p class="c-page-title__group" aria-label="Tags">
                    <?php foreach ($projectTags as $tag) : ?>
                        <?php snippet('utilities/chip', [
                        'label' => esc($tag),
                        'href' => $projectsPage ? $projectsPage->url() . '?tag=' . urlencode($tag) : '#',
                        'theme' => 'tag',
                ]) ?>
                    <?php endforeach ?>
            </p>
                <?php endif ?>

                <?php if ($teamMembers->isNotEmpty()) : ?>
            <div class="c-team-strip" role="group" aria-label="Projektteam">
                    <?php snippet('utilities/avatar-stack', ['persons' => $teamMembers, 'limit' => 3, 'size' => 96]) ?>
              <div class="c-team-strip__text">
                <span class="c-team-strip__label type-label">Projektteam</span>
                <span class="c-team-strip__names type-text-bold-small"><?php foreach ($teamMembers->values() as $i => $member) :
                    ?><?= $i > 0 ? ', ' : '' ?><a href="<?= $member->url() ?>"><?= $member->title()->html() ?></a><?php
                                                                       endforeach ?></span>
              </div>
            </div>
                <?php endif ?>
                <?php
        },
    ]) ?>

  <div id="project-description" class="c-bands" aria-label="Projektbeschreibung" role="region">
    <?php snippet('utilities/layouts', ['layouts' => $page->text()->toLayouts(), 'wrapperClass' => 'grid project-layout-grid designer', 'highlight' => true, 'band' => true]) ?>
  </div>

  <?php if ($page->show_project_step_pictures() == 'true' && count($page->projectUpdatePictures()) > 0) : ?>
  <section class="l-container l-stack project-update-gallery">
      <?php snippet('utilities/section-header', ['title' => 'Bilder aus dem Projekt', 'size' => 'biggest']) ?>
      <?php
        $block = new Kirby\Cms\Block([
            'type' => 'gallery',
            'content' => [
                'images' => $page->projectUpdatePictures(),
                'caption' => 'Bilder aus dem Projekt',
                'crop' => '600x600',
                'ratio' => '1:1',
            ],
        ]);
        print snippet('blocks/gallery', ['block' => $block]);
        ?>
  </section>
  <?php endif ?>

  <?php if ($page->project_steps()->isNotEmpty()) : ?>
  <section id="timeline" class="l-container l-stack" aria-labelledby="timeline-title">
      <?php snippet('utilities/section-header', ['title' => 'Projektentwicklung', 'size' => 'biggest', 'id' => 'timeline-title']) ?>
    <div class="project-steps-wrap">
      <?php snippet(name: 'content-types/projects/projectTimeline', data: ['project_steps' => $page->project_steps()]) ?>
    </div>
  </section>
  <?php endif ?>
  </main>
  <?php snippet('content-types/projects/formModals') ?>
<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
