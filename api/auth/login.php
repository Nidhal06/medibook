<?php
require_once __DIR__ . '/../../includes/auth.php';

$data = request_data();
$email = strtolower(trim((string) ($data['email'] ?? '')));
$password = (string) ($data['password'] ?? '');

$errors = [];
if ($email === '') {
    $errors['email'] = 'Veuillez saisir votre email.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format d\'email invalide.';
}

if ($password === '') {
    $errors['password'] = 'Veuillez saisir votre mot de passe.';
}

if ($errors) {
    json_response([
        'error' => 'Veuillez corriger les champs en erreur.',
        'field_errors' => $errors,
    ], 422);
}

$userResponse = supabase_request('GET', '/profiles?email=eq.' . urlencode($email) . '&select=*');
if (supabase_has_error($userResponse)) {
    json_response(['error' => 'Service indisponible', 'details' => supabase_error_message($userResponse)], 502);
}

$user = supabase_first($userResponse);

if (!$user || !password_verify($password, $user['password'] ?? '')) {
    json_response(['error' => 'Email ou mot de passe incorrect'], 401);
}

if (($user['is_active'] ?? true) !== true) {
    json_response(['error' => 'Ce compte est désactivé'], 403);
}

$_SESSION['user_id'] = $user['id'] ?? null;
$_SESSION['full_name'] = $user['full_name'] ?? '';
$_SESSION['email'] = $user['email'] ?? $email;
$_SESSION['role'] = $user['role'] ?? 'PATIENT';
$_SESSION['phone'] = $user['phone'] ?? '';
$_SESSION['avatar_url'] = $user['avatar_url'] ?? '';
$_SESSION['is_active'] = $user['is_active'] ?? true;

$redirect = '/index.php';
if ($_SESSION['role'] === 'PATIENT') {
    $redirect = '/patient/dashboard.php';
} elseif ($_SESSION['role'] === 'DOCTOR') {
    $redirect = '/doctor/dashboard.php';
} elseif ($_SESSION['role'] === 'ADMIN') {
    $redirect = '/admin/dashboard.php';
}

json_response([
    'success' => true,
    'message' => 'Connexion réussie',
    'redirect' => $redirect
]);
