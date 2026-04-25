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
    <title>Médecins | MediBook</title>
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
                <a class="active" href="/admin/doctors.php">Médecins</a>
                <a href="/admin/appointments.php">Rendez-vous</a>
            </aside>
            <section>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                    <h1>Gestion des médecins</h1>
                    <button class="btn btn-primary" id="openDoctorModal">Ajouter médecin</button>
                </div>
                <div class="panel" style="padding:20px;">
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Spécialité</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="doctorsTableBody">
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

    <div id="doctorModal" class="modal-backdrop">
        <div class="modal">
            <div class="modal-head">
                <h3>Fiche médecin</h3>
            </div>
            <div class="modal-body">
                <form id="doctorForm" class="form">
                    <input type="hidden" name="id" id="doctorId">
                    <div class="grid grid-2">
                        <div><label class="form-label">Nom complet</label><input class="form-control" name="full_name" id="doctorFullName" required></div>
                        <div><label class="form-label">Spécialité</label><input class="form-control" name="specialty" id="doctorSpecialty" required></div>
                    </div>
                    <div class="grid grid-2">
                        <div><label class="form-label">Email</label><input class="form-control" name="email" id="doctorEmail"></div>
                        <div><label class="form-label">Téléphone</label><input class="form-control" name="phone" id="doctorPhone"></div>
                    </div>
                    <div><label class="form-label">Biographie</label><textarea class="form-textarea" name="bio" id="doctorBio" rows="4"></textarea></div>
                    <div class="grid grid-3">
                        <div><label class="form-label">Expérience</label><input class="form-control" name="experience" id="doctorExperience" type="number" min="0"></div>
                        <div><label class="form-label">Note</label><input class="form-control" name="rating" id="doctorRating" type="number" step="0.01" min="0" max="5"></div>
                        <div><label class="form-label">Avatar URL</label><input class="form-control" name="avatar_url" id="doctorAvatar"></div>
                    </div>
                    <div>
                        <label class="form-label">Actif</label>
                        <select class="form-select" name="is_active" id="doctorActive">
                            <option value="true">Oui</option>
                            <option value="false">Non</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-foot">
                <button class="btn btn-outline" type="button" id="closeDoctorModal">Annuler</button>
                <button class="btn btn-primary" type="button" id="saveDoctor">Enregistrer</button>
            </div>
        </div>
    </div>
</body>

</html>