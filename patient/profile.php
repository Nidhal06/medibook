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
    <title>Mon profil | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace patient</div>
                <a href="/patient/dashboard.php">Tableau de bord</a>
                <a href="/patient/search.php">Chercher un médecin</a>
                <a href="/patient/appointments.php">Mes RDV</a>
                <a href="/patient/chatbot.php">Chatbot IA</a>
                <a class="active" href="/patient/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Modifier mon profil</h1>
                <div class="panel" style="padding:20px; max-width:700px;">
                    <form class="form" data-api-form="/api/profile/update.php">
                        <div>
                            <label class="form-label">Nom complet</label>
                            <input class="form-control" name="full_name" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>">
                        </div>
                        <div>
                            <label class="form-label">Téléphone</label>
                            <input class="form-control" name="phone" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>" placeholder="+216 XX XXX XXX">
                        </div>
                        <div>
                            <label class="form-label">Avatar URL</label>
                            <input class="form-control" name="avatar_url" value="<?php echo htmlspecialchars($_SESSION['avatar_url'] ?? ''); ?>" placeholder="https://...">
                        </div>
                        <div class="grid grid-2">
                            <div>
                                <label class="form-label">Nouveau mot de passe</label>
                                <input class="form-control" type="password" name="password" placeholder="Laisser vide pour conserver">
                            </div>
                            <div>
                                <label class="form-label">Confirmer</label>
                                <input class="form-control" type="password" name="confirm_password" placeholder="Confirmez le mot de passe">
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit">Enregistrer</button>
                    </form>
                </div>
            </section>
        </div>
    </main>
</body>

</html>