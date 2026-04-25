<?php
require_once __DIR__ . '/../config/supabase.php';

// Démarre la session PHP une seule fois.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifie si l'utilisateur est connecté.
function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

// Vérifie si le compte est actif.
function isAccountActive(): bool
{
    return ($_SESSION['is_active'] ?? true) === true;
}

// Bloque l'accès si l'utilisateur n'est pas connecté.
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

// Bloque l'accès si le rôle ne correspond pas.
function requireRole(string $role): void
{
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: /index.php');
        exit;
    }
}

function isAdmin(): bool
{
    return ($_SESSION['role'] ?? '') === 'ADMIN';
}
function isDoctor(): bool
{
    return ($_SESSION['role'] ?? '') === 'DOCTOR';
}
function isPatient(): bool
{
    return ($_SESSION['role'] ?? '') === 'PATIENT';
}

// Retourne l'utilisateur courant depuis la session.
function currentUser(): array
{
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'full_name' => $_SESSION['full_name'] ?? '',
        'email' => $_SESSION['email'] ?? '',
        'role' => $_SESSION['role'] ?? '',
        'phone' => $_SESSION['phone'] ?? '',
        'avatar_url' => $_SESSION['avatar_url'] ?? '',
        'is_active' => $_SESSION['is_active'] ?? true,
    ];
}

// Réinitialise complètement la session.
function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

// Raccourci pour récupérer le profil médecin associé à l'utilisateur connecté.
function currentDoctorProfile(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    $doctor = supabase_first(supabase_request('GET', '/doctors?user_id=eq.' . urlencode((string) $_SESSION['user_id']) . '&select=*'));
    return $doctor ?: null;
}

// Raccourci pour récupérer le profil public de l'utilisateur.
function currentProfile(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    $profile = supabase_first(supabase_request('GET', '/profiles?id=eq.' . urlencode((string) $_SESSION['user_id']) . '&select=*'));
    return $profile ?: null;
}
