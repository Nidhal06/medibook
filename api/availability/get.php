<?php
require_once __DIR__ . '/../../includes/auth.php';

$doctorId = trim((string) ($_GET['doctor_id'] ?? ''));
if ($doctorId === '') {
    json_response(['error' => 'doctor_id requis'], 422);
}

$slots = supabase_request('GET', '/availability?doctor_id=eq.' . urlencode($doctorId) . '&order=day_of_week.asc,start_time.asc&select=*');
if (supabase_has_error($slots)) {
    json_response(['error' => 'Impossible de charger les disponibilités', 'details' => supabase_error_message($slots)], 502);
}

json_response(['success' => true, 'data' => supabase_rows($slots)]);
