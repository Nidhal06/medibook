<?php
require_once __DIR__ . '/includes/auth.php';

$doctorId = trim((string) ($_GET['id'] ?? ''));
$doctor = null;
$pageError = null;

if ($doctorId === '') {
    $pageError = 'Médecin introuvable.';
} else {
    $doctorResponse = supabase_request(
        'GET',
        '/doctors?id=eq.' . urlencode($doctorId) . '&is_active=eq.true&select=*'
    );

    if (supabase_has_error($doctorResponse)) {
        $pageError = 'Impossible de charger les informations du médecin.';
    } else {
        $doctor = supabase_first($doctorResponse);
        if (!$doctor) {
            $pageError = 'Médecin introuvable.';
        }
    }
}

$doctorName = (string) ($doctor['full_name'] ?? 'Médecin');
$ratingValue = max(0.0, min(5.0, (float) ($doctor['rating'] ?? 0)));
$roundedRating = round($ratingValue * 2) / 2;
$fullStars = (int) floor($roundedRating);
$hasHalfStar = (($roundedRating - $fullStars) === 0.5);
$emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
$bookingHref = (isLoggedIn() && isPatient()) ? '/patient/search.php' : '/login.php';
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($doctorName); ?> | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="page">
        <div class="container" style="max-width:980px;">
            <a class="btn btn-outline btn-sm" href="/index.php#medecins" style="margin-bottom:14px;">← Retour</a>

            <?php if ($pageError !== null): ?>
                <div class="panel" style="padding:22px;">
                    <h1 style="margin:0 0 8px;">Profil médecin</h1>
                    <p class="form-help" style="margin:0 0 16px;"><?php echo htmlspecialchars($pageError); ?></p>
                    <a class="btn btn-primary" href="/index.php#medecins">Voir les médecins actifs</a>
                </div>
            <?php else: ?>
                <section class="panel doctor-public-hero">
                    <div class="doctor-public-avatar">
                        <?php if (!empty($doctor['avatar_url'])): ?>
                            <img src="<?php echo htmlspecialchars((string) $doctor['avatar_url']); ?>" alt="<?php echo htmlspecialchars($doctorName); ?>" onerror="this.remove(); this.parentElement.classList.add('has-fallback'); this.parentElement.textContent='<?php echo htmlspecialchars(strtoupper(substr($doctorName, 0, 1))); ?>';">
                        <?php else: ?>
                            <div class="doctor-avatar has-fallback"><?php echo htmlspecialchars(strtoupper(substr($doctorName, 0, 1))); ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <h1 style="margin:0 0 8px;"><?php echo htmlspecialchars($doctorName); ?></h1>
                        <div class="badge primary" style="margin-bottom:14px;"><?php echo htmlspecialchars((string) ($doctor['specialty'] ?? 'Spécialité non renseignée')); ?></div>

                        <div class="rating-stars" aria-label="Note <?php echo htmlspecialchars(number_format($ratingValue, 1)); ?> sur 5">
                            <span class="rating-stars__icons">
                                <?php echo str_repeat('★', $fullStars); ?>
                                <?php if ($hasHalfStar): ?><span class="rating-stars__star rating-stars__star--half">★</span><?php endif; ?>
                                <?php echo str_repeat('☆', $emptyStars); ?>
                            </span>
                        </div>

                        <p style="margin:4px 0;"><strong>Expérience:</strong> <?php echo (int) ($doctor['experience'] ?? 0); ?> ans</p>
                        <?php if (!empty($doctor['phone'])): ?>
                            <p style="margin:4px 0;"><strong>Téléphone:</strong> <?php echo htmlspecialchars((string) $doctor['phone']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($doctor['email'])): ?>
                            <p style="margin:4px 0;"><strong>Email:</strong> <?php echo htmlspecialchars((string) $doctor['email']); ?></p>
                        <?php endif; ?>

                        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
                            <a class="btn btn-primary" href="<?php echo htmlspecialchars($bookingHref); ?>">Réserver un rendez-vous</a>
                            <a class="btn btn-outline" href="/index.php#medecins">Retour</a>
                        </div>
                    </div>
                </section>

                <section class="panel" style="padding:22px; margin-top:16px;">
                    <h2 style="margin:0 0 10px;">À propos du médecin</h2>
                    <p style="margin:0; color:var(--gris-fonce);">
                        <?php echo htmlspecialchars((string) ($doctor['bio'] ?? 'Ce médecin n\'a pas encore ajouté de biographie.')); ?>
                    </p>
                </section>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>
