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
    <title>Recherche médecin | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/search.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace patient</div>
                <a href="/patient/dashboard.php">Tableau de bord</a>
                <a class="active" href="/patient/search.php">Chercher un médecin</a>
                <a href="/patient/appointments.php">Mes RDV</a>
                <a href="/patient/chatbot.php">Chatbot IA</a>
                <a href="/patient/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Rechercher et réserver un médecin</h1>
                <div class="panel" style="padding:20px; margin-bottom:20px;">
                    <input class="form-control" id="doctorSearch" type="search" placeholder="Rechercher par nom ou spécialité">
                </div>
                <div id="doctorsGrid" class="grid grid-3"></div>
            </section>
        </div>
    </main>

    <div id="bookingModal" class="modal-backdrop">
        <div class="modal">
            <div class="modal-head">
                <h3>Réserver un rendez-vous</h3>
            </div>
            <div class="modal-body">
                <form id="bookingForm" class="form">
                    <input type="hidden" id="bookingDoctorId" name="doctor_id">
                    <div>
                        <label class="form-label" for="bookingDate">Date</label>
                        <input class="form-control" type="date" id="bookingDate" name="date" required>
                    </div>
                    <div>
                        <label class="form-label" for="bookingTime">Heure</label>
                        <select class="form-select" id="bookingTime" name="time" required></select>
                    </div>
                    <div>
                        <label class="form-label" for="bookingReason">Motif</label>
                        <textarea class="form-textarea" id="bookingReason" name="reason" rows="4" placeholder="Expliquez brièvement votre besoin" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-foot">
                <button class="btn btn-outline" type="button" id="closeBookingModal">Annuler</button>
                <button class="btn btn-primary" type="button" id="submitBooking">Réserver</button>
            </div>
        </div>
    </div>
</body>

</html>