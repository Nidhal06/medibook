<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$data = request_data();
$update = [];

$fullName = clean_text($data['full_name'] ?? '');
$phone = clean_text($data['phone'] ?? '');
$avatarUrl = trim((string) ($data['avatar_url'] ?? ''));
$specialty = clean_text($data['specialty'] ?? '');
$bio = clean_text($data['bio'] ?? '');
$experience = isset($data['experience']) ? (int) $data['experience'] : null;
$rating = isset($data['rating']) ? (float) $data['rating'] : null;
$newPassword = (string) ($data['password'] ?? '');
$confirmPassword = (string) ($data['confirm_password'] ?? '');
$doctorUpdate = [];

if ($fullName !== '') {
    $update['full_name'] = $fullName;
    $_SESSION['full_name'] = $fullName;
}

if ($phone !== '') {
    $update['phone'] = $phone;
    $_SESSION['phone'] = $phone;
}

if ($avatarUrl !== '') {
    $update['avatar_url'] = $avatarUrl;
    $_SESSION['avatar_url'] = $avatarUrl;
}

if ($specialty !== '') {
    $doctorUpdate['specialty'] = $specialty;
}

if ($bio !== '') {
    $doctorUpdate['bio'] = $bio;
}

if ($experience !== null) {
    $doctorUpdate['experience'] = $experience;
}

if ($rating !== null) {
    $doctorUpdate['rating'] = $rating;
}

if ($newPassword !== '') {
    if (mb_strlen($newPassword) < 6) {
        json_response(['error' => 'Le mot de passe doit contenir au moins 6 caractères'], 422);
    }

    if ($newPassword !== $confirmPassword) {
        json_response(['error' => 'Les mots de passe ne correspondent pas'], 422);
    }

    $update['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
}

if (!$update) {
    json_response(['error' => 'Aucune modification envoyée'], 422);
}

$result = supabase_request('PATCH', '/profiles?id=eq.' . urlencode((string) $_SESSION['user_id']), $update);
if (isset($result['error'])) {
    json_response(['error' => $result['error']], 500);
}

if (isDoctor()) {
    $doctorPayload = [];
    if (isset($update['full_name'])) {
        $doctorPayload['full_name'] = $update['full_name'];
    }
    if (isset($update['phone'])) {
        $doctorPayload['phone'] = $update['phone'];
    }
    if (isset($update['avatar_url'])) {
        $doctorPayload['avatar_url'] = $update['avatar_url'];
    }
    if ($doctorUpdate) {
        $doctorPayload = array_merge($doctorPayload, $doctorUpdate);
    }
    if ($doctorPayload) {
        supabase_request('PATCH', '/doctors?user_id=eq.' . urlencode((string) $_SESSION['user_id']), $doctorPayload);
    }
}

json_response([
    'success' => true,
    'message' => 'Profil mis à jour',
    'redirect' => $_SERVER['HTTP_REFERER'] ?? '/index.php'
]);
