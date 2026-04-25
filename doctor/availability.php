<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('DOCTOR');
$doctorProfile = currentDoctorProfile();
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes disponibilités | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/availability.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace médecin</div>
                <a href="/doctor/dashboard.php">Tableau de bord</a>
                <a href="/doctor/appointments.php">Mes RDV</a>
                <a href="/doctor/planning.php">Mon planning</a>
                <a class="active" href="/doctor/availability.php">Mes disponibilités</a>
                <a href="/doctor/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Gérer mes disponibilités</h1>
                <div class="panel" style="padding:20px;">
                    <form id="availabilityForm" class="form" data-doctor-id="<?php echo htmlspecialchars($doctorProfile['id'] ?? ''); ?>">
                        <div id="availabilityRows"></div>
                        <button class="btn btn-primary" type="submit">Enregistrer</button>
                    </form>
                </div>
            </section>
        </div>
    </main>
</body>

</html>