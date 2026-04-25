<?php
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) {
    $redirect = '/index.php';
    if (isPatient()) {
        $redirect = '/patient/dashboard.php';
    } elseif (isDoctor()) {
        $redirect = '/doctor/dashboard.php';
    } elseif (isAdmin()) {
        $redirect = '/admin/dashboard.php';
    }
    header('Location: ' . $redirect);
    exit;
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="page">
        <div class="container" style="max-width:520px;">
            <div class="panel" style="padding:32px;">
                <div style="text-align:center; margin-bottom:20px;">
                    <div class="brand" style="justify-content:center;"><span class="brand-icon">🩺</span><span class="brand-text">MediBook</span></div>
                    <h1>Connexion</h1>
                    <p class="form-help">Accédez à votre espace patient, médecin ou administrateur.</p>
                </div>
                <?php if (isset($_GET['registered']) && $_GET['registered'] === '1'): ?>
                    <div class="alert success" style="margin-bottom:16px;">Compte créé avec succès. Connectez-vous pour continuer.</div>
                <?php endif; ?>
                <form class="form" id="loginForm" data-api-form="/api/auth/login.php" data-auth-form="login" novalidate>
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" placeholder="ex: nom@mail.com" autocomplete="email" required>
                        <div class="form-error" data-field-error="email" aria-live="polite"></div>
                    </div>
                    <div>
                        <label class="form-label" for="password">Mot de passe</label>
                        <input class="form-control" id="password" name="password" type="password" placeholder="Votre mot de passe" autocomplete="current-password" required>
                        <div class="form-error" data-field-error="password" aria-live="polite"></div>
                    </div>
                    <button class="btn btn-primary" type="submit">Se connecter</button>
                </form>
                <p style="margin-top:14px; text-align:center;">Pas encore de compte ? <a href="/register.php" style="color:var(--bleu); font-weight:700;">Créer un compte</a></p>
            </div>
        </div>
    </main>
</body>

</html>