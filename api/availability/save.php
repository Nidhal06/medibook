<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

if (!isDoctor() && !isAdmin()) {
    json_response(['error' => 'Accès refusé'], 403);
}

$data = request_data();
$doctorId = trim((string) ($data['doctor_id'] ?? ''));
$dayOfWeek = trim((string) ($data['day_of_week'] ?? ''));
$startTime = trim((string) ($data['start_time'] ?? ''));
$endTime = trim((string) ($data['end_time'] ?? ''));
$isActive = filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
$slotId = trim((string) ($data['id'] ?? ''));

if ($doctorId === '') {
    $doctorProfile = currentDoctorProfile();
    $doctorId = $doctorProfile['id'] ?? '';
}

if ($doctorId === '' || $dayOfWeek === '' || $startTime === '' || $endTime === '') {
    json_response(['error' => 'Tous les champs sont requis'], 422);
}

$payload = [
    'doctor_id' => $doctorId,
    'day_of_week' => strtoupper($dayOfWeek),
    'start_time' => $startTime,
    'end_time' => $endTime,
    'is_active' => $isActive ?? true,
];

if ($slotId !== '') {
    $result = supabase_request('PATCH', '/availability?id=eq.' . urlencode($slotId), $payload);
} else {
    $result = supabase_request('POST', '/availability', $payload);
}

if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

json_response(['success' => true, 'message' => 'Disponibilité enregistrée']);
