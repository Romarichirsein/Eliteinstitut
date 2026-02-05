<?php
/*
Template Name: Contact
*/
get_header(); ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Contact & Inscriptions</h1>
            <p>Passez nous voir à l'institut ou inscrivez-vous en ligne.</p>
        </div>
    </section>

    <!-- Calendar Section -->
    <section class="section calendar-section" style="padding-bottom: 0;">
        <div class="container">
            <div class="section-header text-center">
                <h2>Prochaines Rentrées</h2>
                <p>Choisissez la session qui vous convient.</p>
            </div>

            <div class="grid grid-3">
                <!-- Intake 1 -->
                <div class="calendar-card glow-card slide-up">
                    <div class="calendar-header">
                        <div class="calendar-date">
                            <span class="date-day">05</span>
                            <span class="date-month">Fév</span>
                        </div>
                        <span class="intake-status status-open">Inscriptions ouvertes</span>
                    </div>
                    <div class="intake-info">
                        <h4>Session Février 2026</h4>
                        <p>Niveaux A1, A2, B1</p>
                    </div>
                </div>

                <!-- Intake 2 -->
                <div class="calendar-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="calendar-header">
                        <div class="calendar-date">
                            <span class="date-day">02</span>
                            <span class="date-month">Mar</span>
                        </div>
                        <span class="intake-status status-open">Bientôt</span>
                    </div>
                    <div class="intake-info">
                        <h4>Session Mars 2026</h4>
                        <p>Tous niveaux (A1 - C1)</p>
                    </div>
                </div>

                <!-- Intake 3 -->
                <div class="calendar-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="calendar-header">
                        <div class="calendar-date">
                            <span class="date-day">06</span>
                            <span class="date-month">Avr</span>
                        </div>
                        <span class="intake-status status-open">Planifié</span>
                    </div>
                    <div class="intake-info">
                        <h4>Session Avril 2026</h4>
                        <p>Examens & Cours</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="pre-inscription">
        <div class="container">
            <div class="contact-grid">
                <!-- Pre-registration Form -->
                <div class="contact-form-wrapper glow-card slide-right">
                    <h2>Formulaire de Pré-inscription</h2>
                    <p style="margin-bottom: 20px; color: var(--color-gray-600);">Remplissez ce formulaire pour envoyer
                        votre demande directement via WhatsApp.</p>

                    <!-- ADS Style Form Integration -->
                    <div class="ads-container">
                        <div class="ads-inner">

                            <h2 class="ads-title">Pré-inscription — Elite Institut 🇩🇪</h2>

                            <form id="adsForm">

                                <div class="row">
                                    <label class="ads-label">Nom</label>
                                    <input type="text" class="ads-input" name="Nom" placeholder="Ex : MOUKAM" required>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Prénom</label>
                                    <input type="text" class="ads-input" name="Prenom" placeholder="Ex : Daniel"
                                        required>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Téléphone</label>
                                    <input type="tel" class="ads-input" name="Telephone"
                                        placeholder="Ex : +237 655 212 395" required>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Email</label>
                                    <input type="email" class="ads-input" name="Email"
                                        placeholder="Ex : exemple@mail.com" required>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Ville</label>
                                    <input type="text" class="ads-input" name="Ville" placeholder="Ex : Yaoundé"
                                        required>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Quartier</label>
                                    <input type="text" class="ads-input" name="Quartier" placeholder="Ex : Biyem-Assi"
                                        required>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Profession / Description</label>
                                    <input type="text" class="ads-input" name="Profession"
                                        placeholder="Ex : Étudiant / Employé / Votre projet...">
                                </div>

                                <div class="row">
                                    <label class="ads-label">Niveau en Allemand</label>
                                    <div class="select-wrap">
                                        <select class="ads-select" name="Niveau" required>
                                            <option value="" disabled selected> -- Choisir le niveau --</option>
                                            <option value="A1">A1 — Débutant</option>
                                            <option value="A2">A2 — Élémentaire</option>
                                            <option value="B1">B1 — Intermédiaire</option>
                                            <option value="B2">B2 — Intermédiaire avancé</option>
                                            <option value="C1">C1 — Autonome</option>
                                            <option value="C2">C2 — Maîtrise</option>
                                            <option value="Visa">Assistance Visa</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="ads-label">Date de passage au centre</label>
                                    <input type="date" class="ads-date" name="Date_du_rendez_vous" required>
                                </div>

                                <button type="button" class="ads-btn" onclick="sendADSWhatsApp()">Envoyer la
                                    Pré-inscription</button>

                            </form>
                        </div>
                    </div>

                    <script>
                        function sendADSWhatsApp() {
                            const form = document.getElementById('adsForm');
                            const data = new FormData(form);

                            let message = "Pré-inscription Elite Institut" + "\\n" + "-----------------------------" + "\\n";

                            const order = [
                                'Nom', 'Prenom', 'Telephone', 'Email', 'Ville', 'Quartier', 'Profession', 'Niveau', 'Date_du_rendez_vous'
                            ];

                            order.forEach(key => {
                                const val = data.get(key) || "";
                                const prettyKey = key.replace(/_/g, ' ')
                                    .split(' ')
                                    .map(w => w.charAt(0).toUpperCase() + w.slice(1))
                                    .join(' ');
                                message += prettyKey + " : " + val + "\\n";
                            });

                            const encoded = encodeURIComponent(message);
                            const phone = "237655212395"; // Numéro Elite Institut

                            window.open(`https://api.whatsapp.com/send?phone=${phone}&text=${encoded}`, "_blank");
                        }
                    </script>

                    <!-- Contact Info -->
                    <div class="contact-info slide-left">
                        <h2>Nos Coordonnées</h2>
                        <p class="mb-4">
                            Nous serons ravis de vous accueillir dans nos locaux pour répondre à toutes vos questions.
                        </p>

                        <div class="contact-info-item">
                            <div class="contact-icon">📍</div>
                            <div>
                                <h4>Adresse</h4>
                                <p>Biyem-Assi, Yaoundé<br>Face Hôtel Roi David</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-icon">📞</div>
                            <div>
                                <h4>Téléphone</h4>
                                <p>+237 655 212 395</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-icon">📧</div>
                            <div>
                                <h4>Email</h4>
                                <p>contact@elite-institut.cm</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-icon">🕒</div>
                            <div>
                                <h4>Horaires d'ouverture</h4>
                                <p>Lundi - Vendredi: 08h00 - 18h00<br>Samedi: 09h00 - 14h00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>

<?php get_footer(); ?>
