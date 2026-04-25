<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('PATIENT');

$userId = $_SESSION['user_id'];
$appointments = supabase_request('GET', '/appointments?patient_id=eq.' . urlencode((string) $userId) . '&order=created_at.desc&select=*,doctor:doctors(id,full_name,specialty,rating)');
$appointments = is_array($appointments) ? $appointments : [];
$total = count($appointments);
$pending = count(array_filter($appointments, fn($item) => ($item['status'] ?? '') === 'PENDING'));
$confirmed = count(array_filter($appointments, fn($item) => ($item['status'] ?? '') === 'CONFIRMED'));
$latest = array_slice($appointments, 0, 5);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord patient | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace patient</div>
                <a class="active" href="/patient/dashboard.php">Tableau de bord</a>
                <a href="/patient/search.php">Chercher un médecin</a>
                <a href="/patient/appointments.php">Mes RDV</a>
                <a href="/patient/chatbot.php">Chatbot IA</a>
                <a href="/patient/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
                <div class="grid grid-3 section">
                    <div class="card">
                        <div class="stat-value"><?php echo $total; ?></div>
                        <div class="stat-label">Total des rendez-vous</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $pending; ?></div>
                        <div class="stat-label">En attente</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $confirmed; ?></div>
                        <div class="stat-label">Confirmés</div>
                    </div>
                </div>
                <div class="panel" style="padding:20px;">
                    <h2>5 derniers rendez-vous</h2>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Médecin</th>
                                    <th>Spécialité</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latest as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars(format_date_fr($item['date'] ?? '')); ?></td>
                                        <td><?php echo htmlspecialchars(substr($item['time'] ?? '', 0, 5)); ?></td>
                                        <td><?php echo htmlspecialchars($item['doctor']['full_name'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['doctor']['specialty'] ?? ''); ?></td>
                                        <td><span
                                                class="badge <?php echo strtolower($item['status'] ?? 'gray'); ?>"><?php echo htmlspecialchars(labelStatut($item['status'] ?? '')); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latest): ?>
                                    <tr>
                                        <td colspan="5">Aucun rendez-vous pour le moment.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>

</html>