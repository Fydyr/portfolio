/**
 * Icon picker pour l'administration.
 * Utilisation : <input type="text" name="icon" data-icon-picker>
 */
(function () {
    const ICONS = [
        // Font Awesome brands
        'fab fa-python', 'fab fa-js', 'fab fa-php', 'fab fa-java', 'fab fa-html5', 'fab fa-css3-alt',
        'fab fa-react', 'fab fa-vuejs', 'fab fa-angular', 'fab fa-node-js', 'fab fa-npm', 'fab fa-yarn',
        'fab fa-git-alt', 'fab fa-github', 'fab fa-gitlab', 'fab fa-bitbucket',
        'fab fa-docker', 'fab fa-linux', 'fab fa-ubuntu', 'fab fa-redhat', 'fab fa-windows', 'fab fa-apple', 'fab fa-android',
        'fab fa-aws', 'fab fa-google', 'fab fa-microsoft', 'fab fa-digital-ocean',
        'fab fa-bootstrap', 'fab fa-sass', 'fab fa-less', 'fab fa-stripe', 'fab fa-paypal',
        'fab fa-wordpress', 'fab fa-drupal', 'fab fa-joomla', 'fab fa-laravel', 'fab fa-symfony',
        'fab fa-figma', 'fab fa-sketch', 'fab fa-trello', 'fab fa-slack', 'fab fa-discord',
        'fab fa-twitter', 'fab fa-linkedin-in', 'fab fa-youtube', 'fab fa-twitch', 'fab fa-instagram', 'fab fa-facebook',
        'fab fa-raspberry-pi', 'fab fa-unity', 'fab fa-steam', 'fab fa-playstation', 'fab fa-xbox',

        // Font Awesome solid
        'fas fa-code', 'fas fa-terminal', 'fas fa-laptop-code', 'fas fa-file-code', 'fas fa-bug',
        'fas fa-database', 'fas fa-server', 'fas fa-cloud', 'fas fa-globe', 'fas fa-network-wired',
        'fas fa-mobile-alt', 'fas fa-tablet-alt', 'fas fa-desktop', 'fas fa-microchip', 'fas fa-memory',
        'fas fa-cogs', 'fas fa-cog', 'fas fa-tools', 'fas fa-wrench', 'fas fa-screwdriver', 'fas fa-hammer',
        'fas fa-palette', 'fas fa-paint-brush', 'fas fa-pen-fancy',
        'fas fa-paper-plane', 'fas fa-envelope', 'fas fa-phone', 'fas fa-map-marker-alt',
        'fas fa-shield-alt', 'fas fa-lock', 'fas fa-unlock', 'fas fa-key', 'fas fa-fingerprint',
        'fas fa-chart-line', 'fas fa-chart-bar', 'fas fa-chart-pie', 'fas fa-tachometer-alt',
        'fas fa-rocket', 'fas fa-bolt', 'fas fa-star', 'fas fa-trophy', 'fas fa-medal',
        'fas fa-heart', 'fas fa-gamepad', 'fas fa-music', 'fas fa-headphones', 'fas fa-film', 'fas fa-book',
        'fas fa-dice-d20', 'fas fa-chess', 'fas fa-puzzle-piece',
        'fas fa-graduation-cap', 'fas fa-user-graduate', 'fas fa-school',
        'fas fa-user', 'fas fa-users', 'fas fa-user-tie', 'fas fa-user-shield', 'fas fa-user-cog',
        'fas fa-folder', 'fas fa-folder-open', 'fas fa-file', 'fas fa-file-pdf', 'fas fa-file-alt',
        'fas fa-cube', 'fas fa-cubes', 'fas fa-layer-group', 'fas fa-project-diagram', 'fas fa-sitemap',
        'fas fa-leaf', 'fas fa-mountain', 'fas fa-info-circle', 'fas fa-question-circle', 'fas fa-exclamation-triangle',
        'fas fa-check-circle', 'fas fa-times-circle',
        'fas fa-search', 'fas fa-eye', 'fas fa-eye-slash', 'fas fa-edit', 'fas fa-trash', 'fas fa-plus', 'fas fa-minus',
        'fas fa-tag', 'fas fa-tags', 'fas fa-bookmark', 'fas fa-clock', 'fas fa-calendar-alt',
        'fas fa-shopping-cart', 'fas fa-credit-card', 'fas fa-euro-sign', 'fas fa-dollar-sign',
        'fas fa-link', 'fas fa-external-link-alt', 'fas fa-download', 'fas fa-upload',
        'fas fa-lightbulb', 'fas fa-coffee',

        // Bootstrap Icons
        'bi bi-info-circle', 'bi bi-journal-text', 'bi bi-palette', 'bi bi-gear',
        'bi bi-phone', 'bi bi-pencil-square', 'bi bi-tag', 'bi bi-heart',
        'bi bi-arrow-left', 'bi bi-plus-circle', 'bi bi-folder-plus', 'bi bi-folder2', 'bi bi-folder',
        'bi bi-trash', 'bi bi-pencil', 'bi bi-eye', 'bi bi-eye-slash',
        'bi bi-check-circle', 'bi bi-x-circle', 'bi bi-exclamation-triangle',
        'bi bi-envelope', 'bi bi-telephone', 'bi bi-geo-alt',
        'bi bi-laptop', 'bi bi-server', 'bi bi-database', 'bi bi-cloud', 'bi bi-globe',
        'bi bi-code-slash', 'bi bi-terminal', 'bi bi-braces',
        'bi bi-house', 'bi bi-person', 'bi bi-people', 'bi bi-shield-check',
        'bi bi-bookmark', 'bi bi-bell', 'bi bi-calendar',
    ];

    function styleEl(el, css) {
        Object.assign(el.style, css);
    }

    function buildPicker(input) {
        const wrap = document.createElement('div');
        wrap.className = 'input-group';
        input.parentNode.insertBefore(wrap, input);

        const previewSpan = document.createElement('span');
        previewSpan.className = 'input-group-text';
        previewSpan.style.minWidth = '44px';
        previewSpan.style.justifyContent = 'center';
        wrap.appendChild(previewSpan);

        wrap.appendChild(input);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-secondary';
        btn.textContent = 'Parcourir';
        wrap.appendChild(btn);

        const updatePreview = () => {
            const val = input.value.trim();
            previewSpan.textContent = '';

            if (val) {
                const icon = document.createElement('i');
                icon.className = val;
                icon.style.fontSize = '16px';
                previewSpan.appendChild(icon);
            } else {
                const fallback = document.createElement('span');
                fallback.className = 'text-muted mono-meta';
                fallback.textContent = '—';
                previewSpan.appendChild(fallback);
            }
        };
        input.addEventListener('input', updatePreview);
        updatePreview();

        btn.addEventListener('click', () => openModal(input));
    }

    let modalEl = null;
    let onKeydown = null;

    function buildModal() {
        const backdrop = document.createElement('div');
        styleEl(backdrop, {
            position: 'fixed', inset: '0', background: 'rgba(11, 13, 17, 0.8)',
            zIndex: '1060', display: 'flex', alignItems: 'center', justifyContent: 'center',
            padding: '24px',
        });

        const dialog = document.createElement('div');
        styleEl(dialog, {
            background: '#151821', color: '#eef0f4',
            border: '1px solid rgba(238, 240, 244, 0.14)', borderRadius: '16px',
            width: '100%', maxWidth: '840px', maxHeight: '88vh',
            display: 'flex', flexDirection: 'column', overflow: 'hidden',
            boxShadow: '0 24px 64px rgba(0, 0, 0, 0.55)',
        });

        dialog.innerHTML = `
            <div style="display:flex; align-items:center; justify-content:space-between;
                        padding:16px 24px; border-bottom:1px solid rgba(238,240,244,0.08);">
                <h2 style="margin:0; font-size:16px; font-weight:500; color:#eef0f4;">Choisir une icône</h2>
                <button type="button" data-close aria-label="Fermer"
                        style="background:none; border:none; color:#788192; font-size:18px; cursor:pointer; line-height:1;">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div style="padding:16px 24px; overflow-y:auto;">
                <input type="text" id="iconPickerSearch" class="form-control"
                       style="margin-bottom:16px;"
                       placeholder="Rechercher (python, database, terminal)">
                <div id="iconPickerGrid" style="display:flex; flex-wrap:wrap; gap:8px;"></div>
                <p style="margin:16px 0 0; font-size:12px; color:#788192;">
                    Ou saisissez directement une classe (<code>fab fa-...</code>, <code>fas fa-...</code>, <code>bi bi-...</code>).
                </p>
            </div>
        `;

        backdrop.appendChild(dialog);
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeModal();
        });
        dialog.querySelector('[data-close]').addEventListener('click', closeModal);

        document.body.appendChild(backdrop);
        return backdrop;
    }

    function closeModal() {
        if (modalEl) {
            modalEl.style.display = 'none';
        }
        if (onKeydown) {
            document.removeEventListener('keydown', onKeydown);
            onKeydown = null;
        }
    }

    function openModal(input) {
        if (!modalEl) {
            modalEl = buildModal();
        } else {
            modalEl.style.display = 'flex';
        }

        const grid = modalEl.querySelector('#iconPickerGrid');
        const search = modalEl.querySelector('#iconPickerSearch');

        const render = (filter = '') => {
            const f = filter.toLowerCase();
            grid.innerHTML = '';
            const matches = ICONS.filter(c => !f || c.toLowerCase().includes(f));
            matches.forEach(cls => {
                const tile = document.createElement('button');
                tile.type = 'button';
                tile.title = cls;
                styleEl(tile, {
                    width: '52px', height: '52px', fontSize: '18px', padding: '0',
                    background: '#0b0d11', color: '#a3aab8',
                    border: '1px solid rgba(238,240,244,0.1)', borderRadius: '8px',
                    transition: 'border-color 150ms cubic-bezier(0.22,1,0.36,1), color 150ms cubic-bezier(0.22,1,0.36,1), background-color 150ms cubic-bezier(0.22,1,0.36,1)',
                    cursor: 'pointer', display: 'flex', alignItems: 'center', justifyContent: 'center',
                });
                tile.onmouseenter = () => {
                    tile.style.background = 'rgba(224,145,69,0.12)';
                    tile.style.borderColor = 'rgba(224,145,69,0.32)';
                    tile.style.color = '#e09145';
                };
                tile.onmouseleave = () => {
                    tile.style.background = '#0b0d11';
                    tile.style.borderColor = 'rgba(238,240,244,0.1)';
                    tile.style.color = '#a3aab8';
                };
                tile.innerHTML = `<i class="${cls}" aria-hidden="true"></i>`;
                tile.addEventListener('click', () => {
                    input.value = cls;
                    input.dispatchEvent(new Event('input'));
                    closeModal();
                });
                grid.appendChild(tile);
            });
            if (matches.length === 0) {
                grid.innerHTML = '<p style="color:#788192; font-size:13px; margin:0;">Aucune icône trouvée.</p>';
            }
        };

        search.value = '';
        render();
        search.oninput = () => render(search.value);

        onKeydown = (e) => { if (e.key === 'Escape') closeModal(); };
        document.addEventListener('keydown', onKeydown);

        setTimeout(() => search.focus(), 50);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('input[data-icon-picker]').forEach(buildPicker);
    });
})();
