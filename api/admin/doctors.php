<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('ADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $doctors = supabase_request('GET', '/doctors?order=created_at.desc&select=*');
    if (supabase_has_error($doctors)) {
        json_response(['error' => 'Impossible de charger les médecins', 'details' => supabase_error_message($doctors)], 502);
    }

    json_response(['success' => true, 'data' => supabase_rows($doctors)]);
}

$data = request_data();
$doctorId = trim((string) ($data['id'] ?? ''));
$payload = [
    'user_id' => $data['user_id'] ?? null,
    'full_name' => clean_text($data['full_name'] ?? ''),
    'specialty' => clean_text($data['specialty'] ?? ''),
    'bio' => clean_text($data['bio'] ?? ''),
    'phone' => clean_text($data['phone'] ?? ''),
    'email' => trim((string) ($data['email'] ?? '')),
    'experience' => (int) ($data['experience'] ?? 0),
    'rating' => (float) ($data['rating'] ?? 0),
    'avatar_url' => trim((string) ($data['avatar_url'] ?? '')),
    'is_active' => isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : true,
];

if ($payload['full_name'] === '' || $payload['specialty'] === '') {
    json_response(['error' => 'Nom et spécialité requis'], 422);
}

if ($doctorId !== '') {
    $result = supabase_request('PATCH', '/doctors?id=eq.' . urlencode($doctorId), $payload);
} else {
    $result = supabase_request('POST', '/doctors', $payload);
}

if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

json_response(['success' => true, 'message' => 'Fiche médecin enregistrée']);
