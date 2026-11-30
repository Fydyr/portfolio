/**
 * Comportement de la page d'accueil : gestion des trois modales
 * (technologies, passions, BUT Informatique).
 */
(function () {

    function readJson(id) {
        const el = document.getElementById(id);
        if (!el) return {};
        try {
            return JSON.parse(el.textContent);
        } catch (e) {
            console.error(`Données illisibles dans #${id}`, e);
            return {};
        }
    }

    function sanitizeDocUrl(url) {
        if (typeof url !== 'string') return null;
        try {
            const parsed = new URL(url, window.location.origin);
            if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
                return parsed.href;
            }
        } catch (e) {
            // URL invalide
        }
        return null;
    }

    function bindModal(modalEl) {
        if (!modalEl) return null;
        if (modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }

        const close = () => {
            modalEl.classList.remove('active');
            setTimeout(() => { modalEl.style.display = 'none'; }, 200);
            document.body.style.overflow = '';
        };

        const open = () => {
            modalEl.style.display = 'flex';
            requestAnimationFrame(() => modalEl.classList.add('active'));
            document.body.style.overflow = 'hidden';
        };

        modalEl.querySelectorAll('.tech-modal-close, .btn-modal-close, .tech-modal-overlay').forEach(el => {
            el.addEventListener('click', close);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modalEl.classList.contains('active')) {
                close();
            }
        });

        return { open, close };
    }

    const techData    = readJson('tech-data');
    const passionData = readJson('passions-data');

    // Modale technologies
    const techModalEl = document.getElementById('techModal');
    const techModal   = bindModal(techModalEl);
    if (techModal) {
        const docBtn = techModalEl.querySelector('.btn-modal-docs');
        document.querySelectorAll('.tech-badge').forEach(badge => {
            badge.addEventListener('click', function () {
                const tech = techData[this.getAttribute('data-tech')];
                if (!tech) return;

                techModalEl.querySelector('.tech-modal-title').textContent = tech.name;
                techModalEl.querySelector('.tech-modal-description').textContent = tech.description;
                techModalEl.querySelector('.tech-type').textContent = tech.type;
                techModalEl.querySelector('.tech-level').textContent = tech.level;

                const iconEl = techModalEl.querySelector('.tech-icon-display');
                iconEl.className = 'tech-icon-display ' + tech.icon;

                const featuresList = techModalEl.querySelector('.tech-features-list');
                featuresList.innerHTML = '';
                (tech.features || []).forEach(feature => {
                    const li = document.createElement('li');
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-check2';
                    icon.setAttribute('aria-hidden', 'true');
                    li.appendChild(icon);
                    li.appendChild(document.createTextNode(feature));
                    featuresList.appendChild(li);
                });

                const safeDocUrl = sanitizeDocUrl(tech.docUrl);
                if (safeDocUrl) {
                    docBtn.href = safeDocUrl;
                    docBtn.hidden = false;
                } else {
                    docBtn.hidden = true;
                }

                techModal.open();
            });
        });
    }

    // Modale passions
    const passionModalEl = document.getElementById('passionModal');
    const passionModal   = bindModal(passionModalEl);
    if (passionModal) {
        document.querySelectorAll('.passion-card').forEach(card => {
            card.addEventListener('click', function () {
                const passion = passionData[this.getAttribute('data-passion')];
                if (!passion) return;

                passionModalEl.querySelector('.passion-modal-title').textContent = passion.name;
                passionModalEl.querySelector('.passion-modal-description').textContent = passion.description;
                passionModalEl.querySelector('.passion-modal-why').textContent = passion.why;

                const iconEl = passionModalEl.querySelector('.passion-icon-display');
                iconEl.className = 'passion-icon-display ' + passion.icon;

                const likesList = passionModalEl.querySelector('.passion-likes-list');
                likesList.innerHTML = '';
                (passion.likes || []).forEach(like => {
                    const li = document.createElement('li');
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-check2';
                    icon.setAttribute('aria-hidden', 'true');
                    li.appendChild(icon);
                    li.appendChild(document.createTextNode(like));
                    likesList.appendChild(li);
                });

                passionModal.open();
            });
        });
    }

    // Modale BUT Informatique
    const butModal = bindModal(document.getElementById('butModal'));
    const butCard  = document.getElementById('but-info-card');
    if (butModal && butCard) {
        butCard.addEventListener('click', butModal.open);
        butCard.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                butModal.open();
            }
        });
    }
})();
