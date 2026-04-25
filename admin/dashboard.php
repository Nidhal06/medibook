<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('ADMIN');

$users = supabase_request('GET', '/profiles?select=id');
$doctors = supabase_request('GET', '/doctors?select=id');
$appointments = supabase_request('GET', '/appointments?select=id,status,created_at&order=created_at.desc');
$usersCount = is_array($users) ? count($users) : 0;
$doctorsCount = is_array($doctors) ? count($doctors) : 0;
$appointmentsCount = is_array($appointments) ? count($appointments) : 0;
$pendingCount = is_array($appointments) ? count(array_filter($appointments, fn($item) => ($item['status'] ?? '') === 'PENDING')) : 0;
$recentActivity = is_array($appointments) ? array_slice($appointments, 0, 6) : [];
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord admin | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Administration</div>
                <a class="active" href="/admin/dashboard.php">Tableau de bord</a>
                <a href="/admin/users.php">Utilisateurs</a>
                <a href="/admin/doctors.php">Médecins</a>
                <a href="/admin/appointments.php">Rendez-vous</a>
            </aside>
            <section>
                <h1>Tableau de bord administrateur</h1>
                <div class="grid grid-4 section">
                    <div class="card">
                        <div class="stat-value"><?php echo $usersCount; ?></div>
                        <div class="stat-label">Utilisateurs</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $doctorsCount; ?></div>
                        <div class="stat-label">Médecins</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $appointmentsCount; ?></div>
                        <div class="stat-label">Rendez-vous</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $pendingCount; ?></div>
                        <div class="stat-label">En attente</div>
                    </div>
                </div>
                <div class="panel" style="padding:20px;">
                    <h2>Activité récente</h2>
                    <ul>
                        <?php foreach ($recentActivity as $item): ?>
                            <li>Rendez-vous <?php echo htmlspecialchars($item['status'] ?? ''); ?> le <?php echo htmlspecialchars(format_date_fr($item['created_at'] ?? date('Y-m-d'))); ?></li>
                        <?php endforeach; ?>
                        <?php if (!$recentActivity): ?>
                            <li>Aucune activité récente.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </section>
        </div>
    </main>
</body>

</html>