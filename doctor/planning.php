<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('DOCTOR');
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon planning | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/appointments.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace médecin</div>
                <a href="/doctor/dashboard.php">Tableau de bord</a>
                <a href="/doctor/appointments.php">Mes RDV</a>
                <a class="active" href="/doctor/planning.php">Mon planning</a>
                <a href="/doctor/availability.php">Mes disponibilités</a>
                <a href="/doctor/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Planning hebdomadaire</h1>
                <div class="panel" style="padding:20px;">
                    <div class="planning-toolbar" style="margin-bottom:14px;">
                        <div class="planning-nav">
                            <button type="button" class="btn btn-outline btn-sm" data-planning-prev>← Précédent</button>
                            <button type="button" class="btn btn-outline btn-sm" data-planning-today>Aujourd'hui</button>
                            <span class="planning-range" data-planning-range></span>
                            <button type="button" class="btn btn-outline btn-sm" data-planning-next>Suivant →</button>
                        </div>
                        <div class="planning-nav planning-date-jump">
                            <label class="form-label" for="planningDate" style="margin:0;">Aller à la date</label>
                            <input class="form-control" id="planningDate" type="date" data-planning-date style="max-width:190px; padding:9px 12px;">
                        </div>
                    </div>
                    <div id="weeklyPlanning" class="calendar-grid"></div>
                    <div class="planning-day-panel" data-planning-day-panel>
                        <h3 style="margin:0 0 10px;">Sélectionnez un jour</h3>
                        <div class="form-help">Cliquez sur une colonne du calendrier pour voir les rendez-vous du jour.</div>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>

</html>