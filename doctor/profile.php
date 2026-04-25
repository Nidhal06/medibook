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
    <title>Mon profil professionnel | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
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
                <a href="/doctor/availability.php">Mes disponibilités</a>
                <a class="active" href="/doctor/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Modifier mon profil professionnel</h1>
                <div class="panel" style="padding:20px; max-width:760px;">
                    <form class="form" data-api-form="/api/profile/update.php">
                        <div class="grid grid-2">
                            <div>
                                <label class="form-label">Nom complet</label>
                                <input class="form-control" name="full_name" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>">
                            </div>
                            <div>
                                <label class="form-label">Téléphone</label>
                                <input class="form-control" name="phone" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>" placeholder="+216 XX XXX XXX">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Avatar URL</label>
                            <input class="form-control" name="avatar_url" value="<?php echo htmlspecialchars($_SESSION['avatar_url'] ?? ''); ?>">
                        </div>
                        <div class="grid grid-3">
                            <div>
                                <label class="form-label">Spécialité</label>
                                <input class="form-control" name="specialty" value="<?php echo htmlspecialchars($doctorProfile['specialty'] ?? ''); ?>" placeholder="Spécialité">
                            </div>
                            <div>
                                <label class="form-label">Années d'expérience</label>
                                <input class="form-control" name="experience" type="number" min="0" value="<?php echo htmlspecialchars((string) ($doctorProfile['experience'] ?? 0)); ?>">
                            </div>
                            <div>
                                <label class="form-label">Note</label>
                                <input class="form-control" name="rating" type="number" min="0" max="5" step="0.01" value="<?php echo htmlspecialchars((string) ($doctorProfile['rating'] ?? 0)); ?>">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Biographie</label>
                            <textarea class="form-textarea" name="bio" rows="5"><?php echo htmlspecialchars($doctorProfile['bio'] ?? ''); ?></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Enregistrer</button>
                    </form>
                </div>
            </section>
        </div>
    </main>
</body>

</html>