<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('ADMIN');

$dateFrom = trim((string) ($_GET['date_from'] ?? ''));
$dateTo = trim((string) ($_GET['date_to'] ?? ''));
$doctorId = trim((string) ($_GET['doctor_id'] ?? ''));
$status = trim((string) ($_GET['status'] ?? ''));

$query = '/appointments?order=date.desc,time.desc&select=*,doctor:doctors(id,full_name,specialty),patient:profiles(id,full_name,email)';
if ($doctorId !== '') {
    $query .= '&doctor_id=eq.' . urlencode($doctorId);
}
if ($status !== '') {
    $query .= '&status=eq.' . urlencode($status);
}
if ($dateFrom !== '') {
    $query .= '&date=gte.' . urlencode($dateFrom);
}
if ($dateTo !== '') {
    $query .= '&date=lte.' . urlencode($dateTo);
}

$appointments = supabase_request('GET', $query);
if (supabase_has_error($appointments)) {
    json_response(['error' => 'Impossible de charger les rendez-vous', 'details' => supabase_error_message($appointments)], 502);
}

json_response(['success' => true, 'data' => supabase_rows($appointments)]);
