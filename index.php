<?php
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) {
    $redirect = '/index.php';
    if (isPatient()) {
        $redirect = '/patient/dashboard.php';
    } elseif (isDoctor()) {
        $redirect = '/doctor/dashboard.php';
    } elseif (isAdmin()) {
        $redirect = '/admin/dashboard.php';
    }
    header('Location: ' . $redirect);
    exit;
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediBook | Réservez votre consultation en ligne</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/home.css">
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.png">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/home.js"></script>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="hero hero--home">
            <div class="container hero-home-wrap">
                <div class="hero-home-content">
                    <span class="badge primary">Plateforme médicale tunisienne</span>
                    <h1 class="hero-home-title">Nous aidons les patients à vivre en meilleure santé, plus longtemps.
                    </h1>
                    <p class="hero-home-lead">MediBook centralise la prise de rendez-vous, les disponibilités des
                        médecins
                        et l'accompagnement digital des patients en Tunisie dans une expérience simple et rapide.</p>
                    <div class="hero-actions hero-home-actions">
                        <a class="btn btn-primary hero-home-cta" href="/register.php">Demander un rendez-vous</a>
                        <a class="btn btn-outline" href="#fonctionnalites">Explorer les services</a>
                    </div>

                    <div class="hero-home-counters">
                        <div class="hero-counter-item">
                            <div class="hero-counter-value">30+</div>
                            <span class="hero-counter-line hero-counter-line--yellow"></span>
                            <div class="hero-counter-label">Années d'expérience</div>
                        </div>
                        <div class="hero-counter-item">
                            <div class="hero-counter-value">15+</div>
                            <span class="hero-counter-line hero-counter-line--purple"></span>
                            <div class="hero-counter-label">Cliniques partenaires</div>
                        </div>
                        <div class="hero-counter-item">
                            <div class="hero-counter-value">100%</div>
                            <span class="hero-counter-line hero-counter-line--blue"></span>
                            <div class="hero-counter-label">Satisfaction patient</div>
                        </div>
                    </div>
                </div>

                <div class="hero-home-media" aria-hidden="true">
                    <div class="hero-home-col">
                        <article class="hero-media-card hero-media-card--lg"
                            style="background-image:url('/assets/img/hero-img01.jpg');">
                        </article>
                        <article class="hero-media-card hero-media-card--md"
                            style="background-image:url('/assets/img/hero-img04.jpg');">
                        </article>
                    </div>
                    <div class="hero-home-col hero-home-col--offset">
                        <article class="hero-media-card hero-media-card--md"
                            style="background-image:url('/assets/img/hero-img02.jpg');">
                        </article>
                        <article class="hero-media-card hero-media-card--md"
                            style="background-image:url('/assets/img/hero-img03.jpg');">
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section id="fonctionnalites" class="section">
            <div class="container">
                <div class="home-section-intro home-section-intro--center">
                    <span class="badge primary">Nos fonctionnalités</span>
                    <h2>Des services pensés pour votre santé</h2>
                    <p>Une expérience fluide pour trouver un médecin, planifier votre consultation et être accompagné à
                        chaque étape.</p>
                </div>

                <div class="features-grid features-grid--home">
                    <article class="card feature-home-card">
                        <div class="feature-icon feature-icon--home">📅</div>
                        <h3>Réservation simple</h3>
                        <p>Recherchez un médecin, choisissez un créneau disponible et envoyez votre demande de
                            rendez-vous en quelques clics.</p>
                        <a class="feature-home-link" href="/register.php"
                            aria-label="Commencer la réservation">&#8594;</a>
                    </article>
                    <article class="card feature-home-card">
                        <div class="feature-icon feature-icon--home">👩‍⚕️</div>
                        <h3>Gestion des médecins</h3>
                        <p>Les médecins gèrent leurs disponibilités hebdomadaires et confirment ou refusent les demandes
                            reçues.</p>
                        <a class="feature-home-link" href="#medecins" aria-label="Voir les médecins">&#8594;</a>
                    </article>
                    <article class="card feature-home-card">
                        <div class="feature-icon feature-icon--home">🤖</div>
                        <h3>Chatbot IA</h3>
                        <p>L’assistant répond en français avec le contexte tunisien et conserve l’historique de la
                            conversation.</p>
                        <a class="feature-home-link" href="/login.php" aria-label="Utiliser le chatbot">&#8594;</a>
                    </article>
                </div>
            </div>
        </section>

        <section id="medecins" class="section section--doctors">
            <div class="container">
                <div class="doctors-home-shell">
                    <div class="home-section-intro home-section-intro--center doctors-home-intro">
                        <span class="badge primary">Médecins actifs</span>
                        <h2>Rencontrez nos meilleurs médecins</h2>
                        <p>Profils vérifiés, spécialités variées et prise de rendez-vous rapide selon vos
                            disponibilités.</p>
                    </div>

                    <div class="carousel-actions carousel-actions--center doctors-carousel-actions">
                        <button class="btn btn-outline btn-sm doctor-nav-btn" type="button" data-carousel-prev
                            aria-label="Précédent">&#8592;</button>
                        <button class="btn btn-outline btn-sm doctor-nav-btn" type="button" data-carousel-next
                            aria-label="Suivant">&#8594;</button>
                    </div>

                    <div class="doctor-carousel" data-doctor-carousel>
                        <div class="doctor-carousel-track" data-doctor-carousel-track>
                            <div class="card">Chargement des médecins...</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container footer-card">
                <div class="grid grid-2" style="align-items:center;">
                    <div>
                        <div class="brand"><span class="brand-icon">🩺</span><span class="brand-text">MediBook</span>
                        </div>
                        <p>Projet académique tunisien de réservation médicale et d’assistance intelligente.</p>
                    </div>
                    <div style="text-align:right; color:var(--gris);">Copyright © 2026 MediBook. Tous droits réservés.
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>