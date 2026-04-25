<?php
require_once __DIR__ . '/../../includes/auth.php';
requireRole('DOCTOR');

$doctorProfile = currentDoctorProfile();
if (!$doctorProfile) {
    json_response(['error' => 'Profil médecin introuvable'], 404);
}

$appointments = supabase_request('GET', '/appointments?doctor_id=eq.' . urlencode((string) $doctorProfile['id']) . '&order=created_at.desc&select=*,patient:profiles(id,full_name,email,phone,avatar_url)');
if (supabase_has_error($appointments)) {
    json_response(['error' => 'Impossible de charger les rendez-vous', 'details' => supabase_error_message($appointments)], 502);
}

json_response(['success' => true, 'data' => supabase_rows($appointments)]);
