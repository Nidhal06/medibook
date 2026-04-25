<?php
require_once __DIR__ . '/../../includes/auth.php';

$q = strtolower(trim((string) ($_GET['q'] ?? '')));
$specialty = trim((string) ($_GET['specialty'] ?? ''));

$doctors = supabase_request('GET', '/doctors?is_active=eq.true&order=created_at.desc&select=*');
if (isset($doctors['error'])) {
    json_response([
        'success' => false,
        'error' => 'Impossible de charger la liste des médecins',
        'details' => $doctors['error'],
    ], 502);
}

$doctorRows = array_values(array_filter(
    is_array($doctors) && array_is_list($doctors) ? $doctors : [],
    fn($row) => is_array($row)
));

$filtered = array_values(array_filter($doctorRows, function (array $doctor) use ($q, $specialty) {
    $matchesQuery = true;
    $matchesSpecialty = true;

    if ($q !== '') {
        $matchesQuery = str_contains(strtolower($doctor['full_name'] ?? ''), $q) || str_contains(strtolower($doctor['specialty'] ?? ''), $q);
    }

    if ($specialty !== '') {
        $matchesSpecialty = strcasecmp($doctor['specialty'] ?? '', $specialty) === 0;
    }

    return $matchesQuery && $matchesSpecialty;
}));

json_response(['success' => true, 'data' => $filtered]);
