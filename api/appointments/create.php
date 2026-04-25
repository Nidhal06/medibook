<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('PATIENT');

$data = request_data();
$doctorId = trim((string) ($data['doctor_id'] ?? ''));
$date = trim((string) ($data['date'] ?? ''));
$time = trim((string) ($data['time'] ?? ''));
$reason = clean_text($data['reason'] ?? '');

if ($doctorId === '' || $date === '' || $time === '') {
    json_response(['error' => 'Médecin, date et heure requis'], 422);
}

if (strtotime($date . ' ' . $time) <= time()) {
    json_response(['error' => 'Le rendez-vous doit être dans le futur'], 422);
}

$conflictResponse = supabase_request('GET', '/appointments?doctor_id=eq.' . urlencode($doctorId) . '&date=eq.' . urlencode($date) . '&time=eq.' . urlencode($time) . '&status=not.in.(CANCELLED,COMPLETED)&select=id');
if (supabase_has_error($conflictResponse)) {
    json_response(['error' => 'Impossible de vérifier les conflits', 'details' => supabase_error_message($conflictResponse)], 502);
}

if (!empty(supabase_rows($conflictResponse))) {
    json_response(['error' => 'Créneau indisponible'], 409);
}

$dayEnum = english_day_from_date($date);
if ($dayEnum === 'SUNDAY') {
    json_response(['error' => 'Aucune disponibilité le dimanche'], 422);
}

$availabilityResponse = supabase_request('GET', '/availability?doctor_id=eq.' . urlencode($doctorId) . '&day_of_week=eq.' . $dayEnum . '&is_active=eq.true&select=*');
if (supabase_has_error($availabilityResponse)) {
    json_response(['error' => 'Impossible de vérifier la disponibilité', 'details' => supabase_error_message($availabilityResponse)], 502);
}

$available = false;
foreach (supabase_rows($availabilityResponse) as $slot) {
    if (time_in_range($time, $slot['start_time'] ?? '00:00:00', $slot['end_time'] ?? '00:00:00')) {
        $available = true;
        break;
    }
}

if (!$available) {
    json_response(['error' => 'Créneau indisponible selon la disponibilité du médecin'], 409);
}

$createdResponse = supabase_request('POST', '/appointments', [
    'patient_id' => $_SESSION['user_id'],
    'doctor_id' => $doctorId,
    'date' => $date,
    'time' => $time,
    'status' => 'PENDING',
    'reason' => $reason,
    'notes' => null,
]);

if (supabase_has_error($createdResponse)) {
    json_response(['error' => 'Impossible de créer le rendez-vous', 'details' => supabase_error_message($createdResponse)], 500);
}

$created = supabase_first($createdResponse);

if (!$created) {
    json_response(['error' => 'Impossible de créer le rendez-vous'], 500);
}

json_response([
    'success' => true,
    'message' => 'Rendez-vous créé, en attente de confirmation du médecin',
    'data' => $created
]);
