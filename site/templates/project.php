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

  <?php
    /* Sprungleiste: ein Ziel je Layout-Zeile, die mit einer Überschrift
       beginnt (Überschriften-Block oder h1–h3 im Text), dazu Bilder und
       Projektentwicklung. */
    $layouts = $page->text()->toLayouts()->filter(fn ($layout) => $layout->isVisible());
    $anchors = [];
    $jumps = [];
    $usedIds = [];
    foreach ($layouts as $layout) {
        $label = null;
        foreach ($layout->columns() as $column) {
            foreach ($column->blocks() as $block) {
                if ($block->type() === 'heading') {
                    $label = trim(strip_tags($block->text()->value()));
                } elseif ($block->type() === 'text' && preg_match('/<h[1-3][^>]*>(.*?)<\/h[1-3]>/is', $block->text()->value(), $m)) {
                    $label = trim(strip_tags($m[1]));
                }
                if ($label) {
                    break 2;
                }
            }
        }
        if (!$label) {
            continue;
        }
        $id = 'abschnitt-' . Kirby\Toolkit\Str::slug($label);
        if (isset($usedIds[$id])) {
            continue;
        }
        $usedIds[$id] = true;
        $anchors[$layout->id()] = $id;
        $jumps[] = ['id' => $id, 'label' => Kirby\Toolkit\Str::short($label, 40, '…')];
    }
    $hasGallery = $page->show_project_step_pictures() == 'true' && count($page->projectUpdatePictures()) > 0;
    if ($hasGallery) {
        $jumps[] = ['id' => 'bilder', 'label' => 'Bilder'];
    }
    if ($page->project_steps()->isNotEmpty()) {
        $jumps[] = ['id' => 'timeline', 'label' => 'Projektentwicklung'];
    }
    ?>
  <?php if (count($jumps) >= 2) : ?>
  <nav class="c-jumpnav" aria-label="Auf dieser Seite">
    <ul class="l-container l-scroller c-jumpnav__list">
      <?php foreach ($jumps as $jump) : ?>
      <li><a class="c-chip-filter gs-c-btn" data-active="false" href="#<?= esc($jump['id'], 'attr') ?>"><?= esc($jump['label']) ?></a></li>
      <?php endforeach ?>
    </ul>
  </nav>
  <?php endif ?>

  <div id="project-description" class="c-bands" aria-label="Projektbeschreibung" role="region">
    <?php snippet('utilities/layouts', ['layouts' => $layouts, 'wrapperClass' => 'grid project-layout-grid designer', 'highlight' => true, 'band' => true, 'anchors' => $anchors]) ?>
  </div>

  <?php if ($hasGallery) : ?>
  <section id="bilder" class="l-container l-stack project-update-gallery">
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
<?php if (count($jumps) >= 2) : ?>
<script>
  // Sprungleiste: markiert den Abschnitt, der gerade oben im Bild ist.
  (() => {
    const links = [...document.querySelectorAll('.c-jumpnav a')];
    const targets = links.map(link => document.querySelector(link.hash)).filter(Boolean);
    if (targets.length === 0) return;
    // Nur die Leiste selbst waagrecht nachführen: scrollIntoView würde auch
    // die Seite bewegen und einen laufenden Sprung abbrechen.
    const list = document.querySelector('.c-jumpnav__list');
    let current = null;
    const setActive = id => {
      if (id === current) return;
      current = id;
      links.forEach(link => {
        const active = link.hash === '#' + id;
        link.dataset.active = active ? 'true' : 'false';
        if (active) {
          link.setAttribute('aria-current', 'true');
          const item = link.parentElement;
          const left = item.offsetLeft - list.offsetLeft;
          if (left < list.scrollLeft || left + item.offsetWidth > list.scrollLeft + list.clientWidth) {
            list.scrollTo({ left: Math.max(0, left - 16), behavior: 'smooth' });
          }
        } else {
          link.removeAttribute('aria-current');
        }
      });
    };
    // Aktiv ist der letzte Abschnitt, dessen Anfang die Sprungleiste erreicht hat.
    const offset = () => document.querySelector('.c-jumpnav').getBoundingClientRect().bottom + 24;
    let ticking = false;
    const update = () => {
      ticking = false;
      const line = offset();
      const passed = targets.filter(target => target.getBoundingClientRect().top <= line);
      setActive(passed.length ? passed[passed.length - 1].id : null);
    };
    window.addEventListener('scroll', () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    }, { passive: true });
    update();
  })();
</script>
<?php endif ?>
<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
