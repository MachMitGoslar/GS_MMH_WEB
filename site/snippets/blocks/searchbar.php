<form method="get" action="<?= url('project-archive') ?>" class="searchbar">
    <input
        type="search"
        name="q"
        placeholder="Projekte, Schlagworte, Orte"
        value="<?= esc(get('q') ?? '') ?>"
        aria-label="Projekte durchsuchen"
    >
    <button type="submit" class="searchbar__submit" aria-label="Suchen"><?php snippet('utilities/icon', ['name' => 'search', 'size' => 20]) ?></button>
</form>

