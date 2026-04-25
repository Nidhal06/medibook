<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('PATIENT');
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes rendez-vous | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/appointments.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace patient</div>
                <a href="/patient/dashboard.php">Tableau de bord</a>
                <a href="/patient/search.php">Chercher un médecin</a>
                <a class="active" href="/patient/appointments.php">Mes RDV</a>
                <a href="/patient/chatbot.php">Chatbot IA</a>
                <a href="/patient/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Mes rendez-vous</h1>
                <div class="panel" style="padding:20px;">
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Médecin</th>
                                    <th>Spécialité</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="appointmentsTableBody">
                                <tr>
                                    <td colspan="6">Chargement...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>

</html>