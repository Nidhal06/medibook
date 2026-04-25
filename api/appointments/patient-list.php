<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('PATIENT');

$appointments = supabase_request('GET', '/appointments?patient_id=eq.' . urlencode((string) $_SESSION['user_id']) . '&order=created_at.desc&select=*,doctor:doctors(id,full_name,specialty,rating,avatar_url)');
if (supabase_has_error($appointments)) {
    json_response(['error' => 'Impossible de charger les rendez-vous', 'details' => supabase_error_message($appointments)], 502);
}

json_response(['success' => true, 'data' => supabase_rows($appointments)]);
