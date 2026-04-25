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
    <title>Utilisateurs | MediBook</title>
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
                <a class="active" href="/admin/users.php">Utilisateurs</a>
                <a href="/admin/doctors.php">Médecins</a>
                <a href="/admin/appointments.php">Rendez-vous</a>
            </aside>
            <section>
                <h1>Gestion des utilisateurs</h1>
                <div class="panel" style="padding:20px;">
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Créé le</th>
                                    <th>Actif</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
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