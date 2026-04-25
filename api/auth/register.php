<?php
require_once __DIR__ . '/../../includes/auth.php';

try {
    $data = request_data();
    $fullName = clean_text($data['full_name'] ?? '');
    $email = strtolower(trim((string) ($data['email'] ?? '')));
    $password = (string) ($data['password'] ?? '');
    $confirmPassword = (string) ($data['confirm_password'] ?? '');
    $phone = clean_text($data['phone'] ?? '');
    $role = strtoupper(trim((string) ($data['role'] ?? '')));

    $errors = [];
    $nameLength = function_exists('mb_strlen') ? mb_strlen($fullName) : strlen($fullName);

    // Validate role (user-facing terms: PATIENT, MEDECIN)
    $allowedRoles = ['PATIENT', 'MEDECIN'];
    if ($role === '' || !in_array($role, $allowedRoles, true)) {
        $errors['role'] = 'Veuillez sélectionner un rôle (Patient ou Médecin).';
    }

    if ($fullName === '') {
        $errors['full_name'] = 'Veuillez saisir votre nom complet.';
    } elseif ($nameLength < 3) {
        $errors['full_name'] = 'Le nom complet doit contenir au moins 3 caractères.';
    } elseif ($nameLength > 100) {
        $errors['full_name'] = 'Le nom complet ne doit pas dépasser 100 caractères.';
    }

    if ($email === '') {
        $errors['email'] = 'Veuillez saisir votre email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format d\'email invalide.';
    }

    if ($phone !== '' && !preg_match('/^\+?[0-9\s\-]{8,20}$/', $phone)) {
        $errors['phone'] = 'Numéro invalide (8 à 20 chiffres, espaces ou tirets).';
    }

    if ($password === '') {
        $errors['password'] = 'Veuillez saisir un mot de passe.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Veuillez confirmer votre mot de passe.';
    } elseif ($password !== '' && $password !== $confirmPassword) {
        $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';
    }

    if ($errors) {
        json_response([
            'error' => 'Veuillez corriger les champs en erreur.',
            'field_errors' => $errors,
        ], 422);
    }

    // Map MEDECIN to DOCTOR for database storage
    $dbRole = ($role === 'MEDECIN') ? 'DOCTOR' : $role;

    $existingResponse = supabase_request('GET', '/profiles?email=eq.' . urlencode($email) . '&select=id');
    if (supabase_has_error($existingResponse)) {
        json_response(['error' => 'Service indisponible', 'details' => supabase_error_message($existingResponse)], 502);
    }

    $existing = supabase_first($existingResponse);
    if ($existing) {
        json_response([
            'error' => 'Cet email est déjà utilisé.',
            'field_errors' => ['email' => 'Cet email est déjà utilisé.'],
        ], 409);
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $createdResponse = supabase_request('POST', '/profiles', [
        'full_name' => $fullName,
        'email' => $email,
        'password' => $hash,
        'role' => $dbRole,
        'phone' => $phone ?: null,
        'avatar_url' => null,
        'is_active' => true,
    ]);

    if (supabase_has_error($createdResponse)) {
        json_response(['error' => 'Impossible de créer le compte', 'details' => supabase_error_message($createdResponse)], 500);
    }

    $created = supabase_first($createdResponse);

    if (!$created) {
        json_response(['error' => 'Impossible de créer le compte'], 500);
    }

    $userId = $created['id'] ?? null;

    // If user is a doctor, create doctor entry
    if ($dbRole === 'DOCTOR' && $userId) {
        $doctorResponse = supabase_request('POST', '/doctors', [
            'user_id' => $userId,
            'full_name' => $fullName,
            'specialty' => 'Généraliste',
            'bio' => null,
            'phone' => $phone ?: null,
            'email' => $email,
            'experience' => 0,
            'rating' => 0.0,
            'avatar_url' => null,
            'is_active' => true,
        ]);

        if (supabase_has_error($doctorResponse)) {
            json_response(['error' => 'Compte créé mais erreur lors de la création du profil médecin', 'details' => supabase_error_message($doctorResponse)], 500);
        }
    }

    json_response([
        'success' => true,
        'message' => 'Compte créé avec succès. Connectez-vous pour continuer.',
        'redirect' => '/login.php?registered=1'
    ]);
} catch (Exception $e) {
    json_response([
        'error' => 'Erreur serveur',
        'details' => $e->getMessage()
    ], 500);
} catch (Error $e) {
    json_response([
        'error' => 'Erreur serveur',
        'details' => $e->getMessage()
    ], 500);
}
