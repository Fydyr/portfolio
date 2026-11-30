<?php ob_start(); ?>

<section class="page-head enter-subtle">
    <span class="section-index">01 · Catalogue</span>
    <h1>Projets</h1>
    <p class="page-head-lead">
        Réalisations backend, outils et applications web. Filtrez par catégorie ou par technologie
    </p>
</section>

<section class="pb-4">
    <?php if (!empty($projects)): ?>
        <div class="filter-panel">
            <div class="filter-panel-head">
                <div class="filter-search-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label for="project-search" class="visually-hidden">Rechercher</label>
                    <input type="search" id="project-search" class="filter-search"
                           placeholder="Rechercher"
                           autocomplete="off">
                </div>
                <div class="filter-tally" aria-live="polite">
                    <span id="filter-count-text"></span>
                    <button type="button" id="filter-reset" class="filter-reset" hidden>Réinitialiser</button>
                </div>
            </div>

            <div class="filter-panel-body">
                <?php
                $facets = [
                    [
                        'kind'   => 'cat',
                        'label'  => 'Catégories',
                        'browse' => 'Catégories',
                        'find'   => 'Filtrer les catégories',
                        'none'   => 'Aucune catégorie',
                        'values' => $allCategories ?? [],
                    ],
                    [
                        'kind'   => 'tag',
                        'label'  => 'Technos',
                        'browse' => 'Technologies',
                        'find'   => 'Filtrer les technologies',
                        'none'   => 'Aucune technologie',
                        'values' => $allTags ?? [],
                    ],
                ];
                ?>

                <?php foreach ($facets as $f): ?>
                    <?php if (empty($f['values'])) continue; ?>
                    <?php $k = $f['kind']; ?>
                    <div class="filter-row">
                        <span class="filter-row-label" id="lbl-<?= $k ?>"><?= htmlspecialchars($f['label']) ?></span>

                        <div class="facet-picker" data-kind="<?= $k ?>">
                            <button type="button" class="facet-trigger js-facet-trigger"
                                    aria-expanded="false" aria-controls="panel-<?= $k ?>">
                                <span><?= htmlspecialchars($f['browse']) ?></span>
                                <span class="chip-count"><?= count($f['values']) ?></span>
                                <i class="bi bi-chevron-down facet-caret" aria-hidden="true"></i>
                            </button>

                            <div class="facet-selected js-facet-selected"></div>

                            <div class="facet-panel" id="panel-<?= $k ?>" data-kind="<?= $k ?>" hidden>
                                <div class="facet-panel-search">
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                    <label for="find-<?= $k ?>" class="visually-hidden"><?= htmlspecialchars($f['find']) ?></label>
                                    <input type="search" id="find-<?= $k ?>" class="facet-search js-facet-find"
                                           placeholder="Filtrer" autocomplete="off">
                                </div>

                                <div class="facet-panel-list" role="group" aria-labelledby="lbl-<?= $k ?>">
                                    <?php foreach ($f['values'] as $v): ?>
                                        <label class="facet-option">
                                            <input type="checkbox" data-kind="<?= $k ?>"
                                                   data-value="<?= htmlspecialchars(mb_strtolower($v)) ?>">
                                            <span class="facet-option-name"><?= htmlspecialchars($v) ?></span>
                                            <span class="chip-count"></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>

                                <p class="facet-panel-none js-facet-none" hidden><?= htmlspecialchars($f['none']) ?></p>

                                <div class="facet-panel-foot">
                                    <button type="button" class="filter-reset js-facet-clear" hidden>
                                        Tout décocher
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($projects)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-folder2" aria-hidden="true"></i></div>
            <h2 class="empty-state-title">Aucun projet publié</h2>
            <p class="empty-state-description">Les projets apparaîtront ici dès leur mise en ligne</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($projects as $project): ?>
                <div class="col-md-6 col-lg-4 project-item"
                     data-cats="<?= htmlspecialchars(implode('|', $project['cats_key'])) ?>"
                     data-tags="<?= htmlspecialchars(implode('|', $project['tags_key'])) ?>"
                     data-search="<?= htmlspecialchars(mb_strtolower(
                         $project['title'] . ' ' . ($project['excerpt'] ?? '') . ' '
                         . implode(' ', $project['tags']) . ' ' . implode(' ', $project['cats'])
                     )) ?>">
                    <?php partial('_project_card', ['project' => $project]); ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="no-results" id="no-results" hidden>
            <div class="empty-state-icon"><i class="bi bi-search" aria-hidden="true"></i></div>
            <h2 class="empty-state-title">Aucun projet ne correspond</h2>
            <p class="empty-state-description">Élargissez la recherche ou retirez un filtre</p>
        </div>
    <?php endif; ?>
</section>

<script>
    (function () {
        const search = document.getElementById('project-search');
        if (!search) return;

        const items   = Array.from(document.querySelectorAll('.project-item'));
        const countEl = document.getElementById('filter-count-text');
        const resetEl = document.getElementById('filter-reset');
        const noneEl  = document.getElementById('no-results');
        const boxes   = Array.from(document.querySelectorAll('.facet-option input'));

        document.documentElement.style.setProperty(
            '--chip-count-w', String(items.length).length + 'ch'
        );

        const fold    = (s) => s.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();
        const rowOf   = (box) => box.closest('.facet-option');
        const labelOf = (box) => rowOf(box).querySelector('.facet-option-name').textContent;

        const active = (kind) => boxes
            .filter(b => b.dataset.kind === kind && b.checked)
            .map(b => b.dataset.value);

        const listOf = (item, kind) =>
            ((kind === 'cat' ? item.dataset.cats : item.dataset.tags) || '')
                .split('|').filter(Boolean);

        const KINDS = ['cat', 'tag'];

        function stateToUrl() {
            const p = new URLSearchParams();
            const q = search.value.trim();
            if (q !== '') p.set('q', q);
            KINDS.forEach(kind => {
                const on = active(kind);
                if (on.length > 0) p.set(kind, on.join(','));
            });
            const qs = p.toString();
            return location.pathname + (qs === '' ? '' : '?' + qs);
        }

        function urlToState() {
            const p = new URLSearchParams(location.search);
            search.value = p.get('q') || '';
            KINDS.forEach(kind => {
                const want = new Set(
                    (p.get(kind) || '').split(',').map(v => v.trim().toLowerCase()).filter(Boolean)
                );
                boxes.filter(b => b.dataset.kind === kind)
                     .forEach(b => { b.checked = want.has(b.dataset.value); });
            });
        }

        function syncUrl(push) {
            const url = stateToUrl();
            if (url === location.pathname + location.search) return;
            history[push ? 'pushState' : 'replaceState']({}, '', url);
        }

        let urlTimer = 0;
        const syncUrlSoon = () => {
            clearTimeout(urlTimer);
            urlTimer = setTimeout(() => syncUrl(false), 250);
        };

        function facetCount(kind, value) {
            const q         = fold(search.value.trim());
            const otherKind = (kind === 'cat') ? 'tag' : 'cat';
            const other     = active(otherKind);

            return items.filter(item => {
                if (q !== '' && !fold(item.dataset.search || '').includes(q)) return false;
                if (!listOf(item, kind).includes(value)) return false;
                if (other.length > 0 && !other.some(v => listOf(item, otherKind).includes(v))) return false;
                return true;
            }).length;
        }

        function apply() {
            const q    = fold(search.value.trim());
            const cats = active('cat');
            const tags = active('tag');

            let shown = 0;
            items.forEach(item => {
                const itemCats = (item.dataset.cats || '').split('|').filter(Boolean);
                const itemTags = (item.dataset.tags || '').split('|').filter(Boolean);

                const okSearch = q === '' || fold(item.dataset.search || '').includes(q);
                const okCats   = cats.length === 0 || cats.some(c => itemCats.includes(c));
                const okTags   = tags.length === 0 || tags.some(t => itemTags.includes(t));
                const visible  = okSearch && okCats && okTags;

                item.hidden = !visible;
                if (visible) shown++;
            });

            boxes.forEach(box => {
                const n = facetCount(box.dataset.kind, box.dataset.value);
                const row = rowOf(box);
                row.querySelector('.chip-count').textContent = n;
                row.classList.toggle('is-empty', n === 0 && !box.checked);
            });

            pickers.forEach(p => p.render());

            const filtering = q !== '' || cats.length > 0 || tags.length > 0;
            countEl.innerHTML = filtering
                ? `<strong>${shown}</strong> / ${items.length} projet${items.length > 1 ? 's' : ''}`
                : `<strong>${items.length}</strong> projet${items.length > 1 ? 's' : ''}`;
            resetEl.hidden = !filtering;
            noneEl.hidden  = shown !== 0;
        }

        function initPicker(root) {
            const kind     = root.dataset.kind;
            const trigger  = root.querySelector('.js-facet-trigger');
            const panel    = root.querySelector('.facet-panel');
            const find     = root.querySelector('.js-facet-find');
            const none     = root.querySelector('.js-facet-none');
            const clear    = root.querySelector('.js-facet-clear');
            const selected = root.querySelector('.js-facet-selected');
            const mine     = boxes.filter(b => b.dataset.kind === kind);

            const open = (on) => {
                panel.hidden = !on;
                trigger.setAttribute('aria-expanded', on ? 'true' : 'false');
                if (on) find.focus();
            };

            trigger.addEventListener('click', () => open(panel.hidden));

            mine.forEach(box => box.addEventListener('change', () => {
                apply();
                syncUrl(true);
            }));

            find.addEventListener('input', () => {
                const q = fold(find.value.trim());
                let hits = 0;
                mine.forEach(box => {
                    const hit = q === '' || fold(labelOf(box)).includes(q);
                    rowOf(box).classList.toggle('is-hidden', !hit);
                    if (hit) hits++;
                });
                none.hidden = hits > 0;
            });

            clear.addEventListener('click', () => {
                mine.forEach(box => { box.checked = false; });
                apply();
                syncUrl(true);
            });

            document.addEventListener('click', (e) => {
                if (!panel.hidden && !root.contains(e.target)) open(false);
            });

            root.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !panel.hidden) {
                    open(false);
                    trigger.focus();
                }
            });

            function render() {
                selected.textContent = '';

                mine.filter(b => b.checked).forEach(box => {
                    const name = labelOf(box);
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'filter-chip for-' + kind;
                    chip.setAttribute('aria-label', 'Retirer le filtre ' + name);
                    chip.textContent = name;

                    const cross = document.createElement('i');
                    cross.className = 'bi bi-x-lg';
                    cross.setAttribute('aria-hidden', 'true');
                    chip.appendChild(cross);

                    chip.addEventListener('click', () => {
                        box.checked = false;
                        apply();
                        syncUrl(true);
                        trigger.focus();
                    });

                    selected.appendChild(chip);
                });

                clear.hidden = !mine.some(b => b.checked);
            }

            return { render };
        }

        const pickers = Array.from(document.querySelectorAll('.facet-picker')).map(initPicker);

        search.addEventListener('input', () => {
            apply();
            syncUrlSoon();
        });

        resetEl.addEventListener('click', () => {
            search.value = '';
            boxes.forEach(box => { box.checked = false; });
            apply();
            syncUrl(true);
        });

        window.addEventListener('popstate', () => {
            clearTimeout(urlTimer);
            urlToState();
            apply();
        });

        urlToState();
        apply();
    })();
</script>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
