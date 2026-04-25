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
                <div class="sidebar-title">Espace médecin</div>
                <a href="/doctor/dashboard.php">Tableau de bord</a>
                <a class="active" href="/doctor/appointments.php">Mes RDV</a>
                <a href="/doctor/planning.php">Mon planning</a>
                <a href="/doctor/availability.php">Mes disponibilités</a>
                <a href="/doctor/profile.php">Mon profil</a>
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
                                    <th>Patient</th>
                                    <th>Motif</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="doctorAppointmentsTableBody">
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