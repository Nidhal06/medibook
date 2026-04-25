<?php
$user = currentUser();
$role = $user['role'] ?? '';
$navLinks = [];

if ($role === 'PATIENT') {
    $navLinks = [
        ['label' => 'Tableau de bord', 'href' => '/patient/dashboard.php'],
        ['label' => 'Recherche', 'href' => '/patient/search.php'],
        ['label' => 'Mes RDV', 'href' => '/patient/appointments.php'],
        ['label' => 'Chatbot IA', 'href' => '/patient/chatbot.php'],
        ['label' => 'Mon profil', 'href' => '/patient/profile.php'],
    ];
} elseif ($role === 'DOCTOR') {
    $navLinks = [
        ['label' => 'Tableau de bord', 'href' => '/doctor/dashboard.php'],
        ['label' => 'Mes RDV', 'href' => '/doctor/appointments.php'],
        ['label' => 'Mon planning', 'href' => '/doctor/planning.php'],
        ['label' => 'Disponibilités', 'href' => '/doctor/availability.php'],
        ['label' => 'Mon profil', 'href' => '/doctor/profile.php'],
    ];
} elseif ($role === 'ADMIN') {
    $navLinks = [
        ['label' => 'Tableau de bord', 'href' => '/admin/dashboard.php'],
        ['label' => 'Utilisateurs', 'href' => '/admin/users.php'],
        ['label' => 'Médecins', 'href' => '/admin/doctors.php'],
        ['label' => 'RDV', 'href' => '/admin/appointments.php'],
    ];
}
?>
<header class="site-header">
    <div class="container nav-shell">
        <a class="brand" href="/index.php">
            <span class="brand-icon">🩺</span>
            <span class="brand-text">MediBook</span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Ouvrir le menu"
            onclick="document.body.classList.toggle('nav-open')">
            <span></span><span></span><span></span>
        </button>
        <nav class="site-nav<?php echo $navLinks ? '' : ' site-nav--guest'; ?>">
            <?php if ($navLinks): ?>
            <?php foreach ($navLinks as $link): ?>
            <a href="<?php echo $link['href']; ?>"><?php echo $link['label']; ?></a>
            <?php endforeach; ?>
            <?php else: ?>
            <a href="/index.php#fonctionnalites">Fonctionnalités</a>
            <a href="/index.php#medecins">Médecins</a>
            <?php endif; ?>
        </nav>
        <div class="nav-actions">
            <?php if (isLoggedIn()): ?>
            <span class="user-chip"><?php echo htmlspecialchars($user['full_name']); ?></span>
            <a class="btn btn-outline" href="/logout.php">Déconnexion</a>
            <?php else: ?>
            <a class="btn btn-outline" href="/login.php">Connexion</a>
            <a class="btn btn-primary" href="/register.php">Créer un compte</a>
            <?php endif; ?>
        </div>
    </div>
</header>