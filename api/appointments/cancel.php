<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('PATIENT');

$data = request_data();
$appointmentId = trim((string) ($data['id'] ?? $data['appointment_id'] ?? ''));

if ($appointmentId === '') {
    json_response(['error' => 'Identifiant du rendez-vous requis'], 422);
}

$appointmentResponse = supabase_request('GET', '/appointments?id=eq.' . urlencode($appointmentId) . '&patient_id=eq.' . urlencode((string) $_SESSION['user_id']) . '&select=*');
if (supabase_has_error($appointmentResponse)) {
    json_response(['error' => 'Impossible de charger le rendez-vous', 'details' => supabase_error_message($appointmentResponse)], 502);
}

$appointment = supabase_first($appointmentResponse);
if (!$appointment) {
    json_response(['error' => 'Rendez-vous introuvable'], 404);
}

$datetime = ($appointment['date'] ?? '') . ' ' . ($appointment['time'] ?? '');
if (strtotime($datetime) <= time()) {
    json_response(['error' => 'Impossible d’annuler un rendez-vous passé'], 422);
}

if (!in_array($appointment['status'] ?? '', ['PENDING', 'CONFIRMED'], true)) {
    json_response(['error' => 'Ce rendez-vous ne peut pas être annulé'], 422);
}

$result = supabase_request('PATCH', '/appointments?id=eq.' . urlencode($appointmentId), [
    'status' => 'CANCELLED',
    'updated_at' => gmdate('c'),
]);

if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

json_response(['success' => true, 'message' => 'Rendez-vous annulé']);
