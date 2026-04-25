<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$doctorId = trim((string) ($_GET['doctor_id'] ?? ''));
$date = trim((string) ($_GET['date'] ?? ''));

if ($doctorId === '' || $date === '') {
    json_response(['error' => 'doctor_id et date requis'], 422);
}

$appointments = supabase_request(
    'GET',
    '/appointments?doctor_id=eq.' . urlencode($doctorId) . '&date=eq.' . urlencode($date) . '&status=not.in.(CANCELLED,COMPLETED)&select=time,status'
);

if (supabase_has_error($appointments)) {
    json_response(['error' => 'Impossible de charger les créneaux occupés', 'details' => supabase_error_message($appointments)], 502);
}

json_response(['success' => true, 'data' => supabase_rows($appointments)]);
