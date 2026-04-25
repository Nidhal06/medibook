<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('ADMIN');
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rendez-vous | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/admin.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Administration</div>
                <a href="/admin/dashboard.php">Tableau de bord</a>
                <a href="/admin/users.php">Utilisateurs</a>
                <a href="/admin/doctors.php">Médecins</a>
                <a class="active" href="/admin/appointments.php">Rendez-vous</a>
            </aside>
            <section>
                <h1>Supervision des rendez-vous</h1>
                <div class="panel" style="padding:20px; margin-bottom:16px;">
                    <div class="grid grid-4">
                        <input class="form-control" id="filterDoctor" placeholder="ID médecin">
                        <input class="form-control" id="filterStatus" placeholder="Statut">
                        <input class="form-control" id="filterDateFrom" type="date">
                        <input class="form-control" id="filterDateTo" type="date">
                    </div>
                    <div style="margin-top:12px;">
                        <button class="btn btn-primary" id="applyAppointmentFilters">Filtrer</button>
                    </div>
                </div>
                <div class="panel" style="padding:20px;">
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Patient</th>
                                    <th>Médecin</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody id="adminAppointmentsTableBody">
                                <tr>
                                    <td colspan="5">Chargement...</td>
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