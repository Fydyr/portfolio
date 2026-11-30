<?php ob_start(); ?>

<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

<section class="page-head enter-subtle">
    <span class="section-index">Contact</span>
    <h1>Me contacter</h1>
    <p class="page-head-lead">
        Pour une opportunité en CDI, un échange technique ou une question sur un projet
    </p>
</section>

<div id="message-container"></div>

<div class="contact-grid">
    <div class="card">
        <div class="card-body">
            <form id="contact-form" novalidate>
                <div class="mb-3">
                    <label for="user_name" class="form-label">Nom *</label>
                    <input type="text" class="form-control" id="user_name" name="user_name"
                           placeholder="Prénom et nom" required>
                </div>

                <div class="mb-3">
                    <label for="user_email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="user_email" name="user_email"
                           placeholder="nom@domaine.fr" required>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Sujet *</label>
                    <input type="text" class="form-control" id="subject" name="subject"
                           placeholder="Objet du message" required>
                </div>

                <div class="mb-4">
                    <label for="message" class="form-label">Message *</label>
                    <textarea class="form-control" id="message" name="message" rows="6"
                              placeholder="Votre message" required></textarea>
                </div>

                <!-- Protection anti-spam (honeypot) -->
                <div style="display: none;" aria-hidden="true">
                    <label for="honeypot">Ne pas remplir ce champ</label>
                    <input type="text" id="honeypot" name="honeypot" tabindex="-1" autocomplete="off">
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary" id="submit-btn">
                        <span id="btn-text">Envoyer le message</span>
                    </button>
                    <span class="mono-meta">* Champs obligatoires</span>
                </div>
            </form>
        </div>
    </div>

    <aside>
        <p class="footer-heading">Coordonnées directes</p>
        <ul class="contact-info-list">
            <li>
                <a href="mailto:enzofournier.contact@gmail.com" class="contact-info-item">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <span>enzofournier.contact@gmail.com</span>
                </a>
            </li>
            <li>
                <a href="https://github.com/Fydyr" target="_blank" rel="noopener noreferrer" class="contact-info-item">
                    <i class="bi bi-github" aria-hidden="true"></i>
                    <span>github.com/Fydyr</span>
                </a>
            </li>
            <li>
                <a href="https://www.linkedin.com/in/enzo-fournier-2746ba2b3/" target="_blank" rel="noopener noreferrer" class="contact-info-item">
                    <i class="bi bi-linkedin" aria-hidden="true"></i>
                    <span>LinkedIn</span>
                </a>
            </li>
            <li>
                <div class="contact-info-item">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <span>Hauts-de-France, France</span>
                </div>
            </li>
        </ul>
    </aside>
</div>

<script>
    const EMAIL_CONFIG = {
        serviceID: 'service_u8szg5e',
        templateID: 'template_44x6gab',
        publicKey: 'urMgueUb4s3PG7SLq'
    };

    emailjs.init(EMAIL_CONFIG.publicKey);

    document.getElementById('contact-form').addEventListener('submit', function (event) {
        event.preventDefault();

        if (document.querySelector('input[name="honeypot"]').value !== '') {
            showMessage('Tentative de spam détectée.', 'error');
            return;
        }

        const requiredFields = ['user_name', 'user_email', 'subject', 'message'];
        let hasErrors = false;

        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                hasErrors = true;
            } else {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            }
        });

        const emailInput = document.getElementById('user_email');
        if (emailInput.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
            emailInput.classList.add('is-invalid');
            emailInput.classList.remove('is-valid');
            hasErrors = true;
        }

        if (hasErrors) {
            showMessage('Veuillez remplir correctement tous les champs obligatoires.', 'error');
            return;
        }

        const submitBtn = document.getElementById('submit-btn');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Envoi en cours...';

        emailjs.sendForm(EMAIL_CONFIG.serviceID, EMAIL_CONFIG.templateID, this)
            .then(function () {
                showMessage('Message envoyé. Je vous répondrai dès que possible.', 'success');
                document.getElementById('contact-form').reset();
                document.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
                    el.classList.remove('is-valid', 'is-invalid');
                });
            }, function () {
                showMessage("Erreur lors de l'envoi. Réessayez ou écrivez directement à enzofournier.contact@gmail.com.", 'error');
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Envoyer le message';
            });
    });

    function showMessage(text, type) {
        const container = document.getElementById('message-container');
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle';

        container.innerHTML = '';
        const div = document.createElement('div');
        div.className = `alert ${alertClass}`;
        div.setAttribute('role', type === 'success' ? 'status' : 'alert');

        const i = document.createElement('i');
        i.className = `bi ${icon}`;
        i.setAttribute('aria-hidden', 'true');

        const span = document.createElement('span');
        span.textContent = text;

        div.appendChild(i);
        div.appendChild(span);
        container.appendChild(div);

        container.scrollIntoView({ behavior: 'smooth', block: 'center' });

        setTimeout(() => {
            div.style.opacity = '0';
            div.style.transform = 'translateY(-6px)';
            setTimeout(() => { container.innerHTML = ''; }, 220);
        }, 8000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('input[required], textarea[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function () {
                this.classList.toggle('is-invalid', this.value.trim() === '');
                this.classList.toggle('is-valid', this.value.trim() !== '');
            });
            input.addEventListener('input', function () {
                if (this.classList.contains('is-invalid') && this.value.trim() !== '') {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        });

        const emailInput = document.getElementById('user_email');
        emailInput.addEventListener('blur', function () {
            const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
            this.classList.toggle('is-invalid', !valid);
            this.classList.toggle('is-valid', valid);
        });
    });
</script>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
