<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('ADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $users = supabase_request('GET', '/profiles?order=created_at.desc&select=*');
    if (supabase_has_error($users)) {
        json_response(['error' => 'Impossible de charger les utilisateurs', 'details' => supabase_error_message($users)], 502);
    }

    json_response(['success' => true, 'data' => supabase_rows($users)]);
}

$data = request_data();
$userId = trim((string) ($data['id'] ?? ''));
$role = trim((string) ($data['role'] ?? ''));
$isActive = isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null;

if ($userId === '') {
    json_response(['error' => 'Identifiant utilisateur requis'], 422);
}

$payload = [];
if ($role !== '') {
    $payload['role'] = strtoupper($role);
}
if ($isActive !== null) {
    $payload['is_active'] = $isActive;
}

if (!$payload) {
    json_response(['error' => 'Aucune donnée à modifier'], 422);
}

$result = supabase_request('PATCH', '/profiles?id=eq.' . urlencode($userId), $payload);
if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

json_response(['success' => true, 'message' => 'Utilisateur mis à jour']);
