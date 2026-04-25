<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
requireRole('DOCTOR');

$doctorProfile = currentDoctorProfile();
$appointments = [];
if ($doctorProfile) {
    $appointments = supabase_request('GET', '/appointments?doctor_id=eq.' . urlencode((string) $doctorProfile['id']) . '&order=created_at.desc&select=*,patient:profiles(id,full_name,email)');
}
$appointments = is_array($appointments) ? $appointments : [];
$total = count($appointments);
$pendingToday = count(array_filter($appointments, fn($item) => ($item['status'] ?? '') === 'PENDING' && ($item['date'] ?? '') === date('Y-m-d')));
$confirmedMonth = count(array_filter($appointments, fn($item) => ($item['status'] ?? '') === 'CONFIRMED' && substr(($item['date'] ?? ''), 0, 7) === date('Y-m')));
$latestPending = array_values(array_filter($appointments, fn($item) => ($item['status'] ?? '') === 'PENDING'));
$latestPending = array_slice($latestPending, 0, 5);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord médecin | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/appointments.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page">
        <div class="container sidebar-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Espace médecin</div>
                <a class="active" href="/doctor/dashboard.php">Tableau de bord</a>
                <a href="/doctor/appointments.php">Mes RDV</a>
                <a href="/doctor/planning.php">Mon planning</a>
                <a href="/doctor/availability.php">Mes disponibilités</a>
                <a href="/doctor/profile.php">Mon profil</a>
            </aside>
            <section>
                <h1>Bienvenue, Dr <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
                <div class="grid grid-3 section">
                    <div class="card">
                        <div class="stat-value"><?php echo $total; ?></div>
                        <div class="stat-label">Total RDV</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $pendingToday; ?></div>
                        <div class="stat-label">En attente aujourd'hui</div>
                    </div>
                    <div class="card">
                        <div class="stat-value"><?php echo $confirmedMonth; ?></div>
                        <div class="stat-label">Confirmés ce mois</div>
                    </div>
                </div>
                <div class="panel" style="padding:20px;">
                    <h2>Dernières demandes en attente</h2>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Patient</th>
                                    <th>Motif</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latestPending as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars(format_date_fr($item['date'] ?? '')); ?></td>
                                        <td><?php echo htmlspecialchars(substr($item['time'] ?? '', 0, 5)); ?></td>
                                        <td><?php echo htmlspecialchars($item['patient']['full_name'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['reason'] ?? ''); ?></td>
                                        <td>
                                            <button class="btn btn-success btn-sm js-confirm" data-id="<?php echo htmlspecialchars($item['id'] ?? ''); ?>">Confirmer</button>
                                            <button class="btn btn-danger btn-sm js-refuse" data-id="<?php echo htmlspecialchars($item['id'] ?? ''); ?>">Refuser</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$latestPending): ?>
                                    <tr>
                                        <td colspan="5">Aucune demande en attente.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel" style="padding:20px; margin-top:20px;">
                    <div class="planning-toolbar">
                        <h2 style="margin:0;">Planning hebdomadaire</h2>
                        <div class="planning-nav">
                            <button type="button" class="btn btn-outline btn-sm" data-planning-prev>← Précédent</button>
                            <button type="button" class="btn btn-outline btn-sm" data-planning-today>Aujourd'hui</button>
                            <span class="planning-range" data-planning-range></span>
                            <button type="button" class="btn btn-outline btn-sm" data-planning-next>Suivant →</button>
                        </div>
                        <div class="planning-nav planning-date-jump">
                            <label class="form-label" for="planningDateDashboard" style="margin:0;">Aller à la date</label>
                            <input class="form-control" id="planningDateDashboard" type="date" data-planning-date style="max-width:190px; padding:9px 12px;">
                        </div>
                    </div>
                    <div id="weeklyPlanning" class="calendar-grid"></div>
                    <div class="planning-day-panel" data-planning-day-panel>
                        <h3 style="margin:0 0 10px;">Sélectionnez un jour</h3>
                        <div class="form-help">Cliquez sur une colonne du calendrier pour voir les rendez-vous du jour.</div>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>

</html>