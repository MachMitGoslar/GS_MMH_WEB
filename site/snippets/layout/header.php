<?php
/**
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 */
?>

<?php
$navigation = $site->navigation()?->toPages();
// $back: null = Elternseite (automatisch), false = aus, ['url' =>, 'label' =>] = Override
$backLink = mmhBackLink($page ?? null, $back ?? null);
?>


<?php if ($kirby->option('debug')) : ?>
<div class="debug-warning">
    Dies ist eine Staging-Umgebung. Die angezeigten Inhalte dienen nur zu Testzwecken!
</div>
<?php endif ?>
<header class="header flex" id="mainNavHeader">
    <div class="mobileMenuWrapper">
        <div class="mobileMenuWrapper__start">
            <?php if ($backLink) : ?>
                <a class="header-back" href="<?= esc($backLink['url'], 'attr') ?>" aria-label="<?= esc($backLink['label'], 'attr') ?>">
                    <?php snippet('utilities/icon', ['name' => 'chevron-left', 'size' => 24]) ?>
                </a>
            <?php endif ?>
            <a class="logo type-text-bold block" href="<?=$site->url()?>">
                <?=svg('assets/svg/machmit-logo.svg')?>
            </a>
        </div>
        <button id="menu-toggle" type="button" class="hamburger" aria-expanded="false" aria-controls="mainNav" aria-label="Menü öffnen" data-label-open="Menü öffnen" data-label-close="Menü schließen">
            <span class="hamburger__open"><?php snippet('utilities/icon', ['name' => 'menu', 'size' => 24]) ?></span>
            <span class="hamburger__close"><?php snippet('utilities/icon', ['name' => 'x', 'size' => 24]) ?></span>
        </button>
    </div>
    <?php if ($navigation) : ?>
        <nav class="mainNav" id="mainNav" aria-label="Hauptnavigation">
            <ul class="mainNav-list">
                <?php foreach ($navigation as $child) : ?>
                    <li class="mainNav-list-item">
                        <a <?php e($child->isOpen(), ' class="active" aria-current="page"') ?> href="<?=$child->url()?>"><?=$child->title()?></a>
                    </li>
                <?php endforeach ?>
            </ul>
        </nav>
    <?php endif; ?>
    <div class="placeholder" aria-hidden="true"></div>
</header>
