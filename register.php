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
    <title>Inscription | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="page">
        <div class="container" style="max-width:560px;">
            <div class="panel" style="padding:32px;">
                <div style="text-align:center; margin-bottom:20px;">
                    <div class="brand" style="justify-content:center;"><span class="brand-icon">🩺</span><span class="brand-text">MediBook</span></div>
                    <h1>Inscription</h1>
                    <p class="form-help">Créez votre compte pour accéder à MediBook.</p>
                </div>
                <form class="form" id="registerForm" data-api-form="/api/auth/register.php" data-auth-form="register" novalidate>
                    <div style="margin-bottom:20px;">
                        <label class="form-label">Sélectionnez votre rôle</label>
                        <div style="display:flex; gap:20px; margin-top:10px;">
                            <label style="display:flex; align-items:center; cursor:pointer; flex:1;">
                                <input type="radio" name="role" value="PATIENT" checked style="margin-right:8px; cursor:pointer;">
                                <span>Patient</span>
                            </label>
                            <label style="display:flex; align-items:center; cursor:pointer; flex:1;">
                                <input type="radio" name="role" value="MEDECIN" style="margin-right:8px; cursor:pointer;">
                                <span>Médecin</span>
                            </label>
                        </div>
                        <div class="form-error" data-field-error="role" aria-live="polite"></div>
                    </div>
                    <div>
                        <label class="form-label" for="full_name">Nom complet</label>
                        <input class="form-control" id="full_name" name="full_name" type="text" placeholder="Votre nom complet" autocomplete="name" minlength="3" maxlength="100" required>
                        <div class="form-error" data-field-error="full_name" aria-live="polite"></div>
                    </div>
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" placeholder="ex: nom@mail.com" autocomplete="email" required>
                        <div class="form-error" data-field-error="email" aria-live="polite"></div>
                    </div>
                    <div>
                        <label class="form-label" for="phone">Téléphone</label>
                        <input class="form-control" id="phone" name="phone" type="text" placeholder="ex: +216 XX XXX XXX" autocomplete="tel" maxlength="20">
                        <div class="form-error" data-field-error="phone" aria-live="polite"></div>
                    </div>
                    <div>
                        <label class="form-label" for="password">Mot de passe</label>
                        <input class="form-control" id="password" name="password" type="password" minlength="6" maxlength="128" autocomplete="new-password" placeholder="Au moins 6 caractères" required>
                        <div class="form-error" data-field-error="password" aria-live="polite"></div>
                    </div>
                    <div>
                        <label class="form-label" for="confirm_password">Confirmer le mot de passe</label>
                        <input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="6" maxlength="128" autocomplete="new-password" placeholder="Confirmez le mot de passe" required>
                        <div class="form-error" data-field-error="confirm_password" aria-live="polite"></div>
                    </div>
                    <button class="btn btn-primary" type="submit">Créer le compte</button>
                </form>
                <p style="margin-top:14px; text-align:center;">Déjà un compte ? <a href="/login.php" style="color:var(--bleu); font-weight:700;">Se connecter</a></p>
            </div>
        </div>
    </main>
</body>

</html>