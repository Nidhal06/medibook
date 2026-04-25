<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('DOCTOR');

$data = request_data();
$appointmentId = trim((string) ($data['id'] ?? $data['appointment_id'] ?? ''));
$doctorProfile = currentDoctorProfile();

if ($appointmentId === '') {
    json_response(['error' => 'Identifiant du rendez-vous requis'], 422);
}

if (!$doctorProfile) {
    json_response(['error' => 'Profil médecin introuvable'], 404);
}

$appointmentResponse = supabase_request('GET', '/appointments?id=eq.' . urlencode($appointmentId) . '&doctor_id=eq.' . urlencode((string) $doctorProfile['id']) . '&select=*');
if (supabase_has_error($appointmentResponse)) {
    json_response(['error' => 'Impossible de charger le rendez-vous', 'details' => supabase_error_message($appointmentResponse)], 502);
}

$appointment = supabase_first($appointmentResponse);
if (!$appointment) {
    json_response(['error' => 'Rendez-vous introuvable'], 404);
}

$result = supabase_request('PATCH', '/appointments?id=eq.' . urlencode($appointmentId), [
    'status' => 'CONFIRMED',
    'updated_at' => gmdate('c'),
]);

if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

json_response(['success' => true, 'message' => 'Rendez-vous confirmé']);
