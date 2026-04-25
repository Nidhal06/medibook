<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

if (!isDoctor() && !isAdmin()) {
    json_response(['error' => 'Accès refusé'], 403);
}

$data = request_data();
$slotId = trim((string) ($data['id'] ?? $data['slot_id'] ?? ''));
if ($slotId === '') {
    json_response(['error' => 'Identifiant requis'], 422);
}

$result = supabase_request('PATCH', '/availability?id=eq.' . urlencode($slotId), [
    'is_active' => false,
]);

if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

json_response(['success' => true, 'message' => 'Créneau désactivé']);
