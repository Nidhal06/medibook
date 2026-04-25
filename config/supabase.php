<?php
// Les valeurs sensibles doivent venir de l'environnement local ou de l'hébergement.
define('SUPABASE_URL', getenv('SUPABASE_URL') ?: '');
define('SUPABASE_API_KEY', getenv('SUPABASE_API_KEY') ?: '');
define('GROQ_API_KEY', getenv('GROQ_API_KEY') ?: '');
define('GROQ_MODEL', getenv('GROQ_MODEL') ?: 'llama-3.1-8b-instant');

// Lit les données reçues en JSON ou en POST classique.
function request_data(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    if (!empty($_POST)) {
        return $_POST;
    }

    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

// Renvoie une réponse JSON standard.
function json_response(array $payload, int $statusCode = 200): void
{
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

// Appelle l'API REST Supabase.
function supabase_request(string $method, string $endpoint, ?array $data = null, ?string $token = null): array
{
    $url = rtrim(SUPABASE_URL, '/') . '/rest/v1' . $endpoint;
    $headers = [
        'apikey: ' . SUPABASE_API_KEY,
        'Authorization: Bearer ' . ($token ?? SUPABASE_API_KEY),
        'Content-Type: application/json',
        'Accept: application/json',
        'Prefer: return=representation'
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
    }

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $errno = curl_errno($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // Depuis PHP 8.0, curl_close n'a plus d'effet. On évite l'appel pour rester compatible PHP 8.5+.

    // Fallback dev: certains environnements Windows n'ont pas de bundle CA configuré.
    // On retente sans vérification SSL uniquement en cas d'erreur certificat explicite.
    $isSslCertError = $response === false
        && ($errno === CURLE_SSL_CONNECT_ERROR || stripos($error, 'SSL certificate') !== false || stripos($error, 'certificate verify failed') !== false);

    if ($isSslCertError) {
        curl_setopt_array($ch, [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    }

    if ($response === false) {
        return ['error' => $error ?: 'Erreur réseau Supabase'];
    }

    $decoded = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['error' => 'Réponse Supabase invalide', 'raw' => $response, 'status' => $httpCode];
    }

    if ($httpCode >= 400) {
        return ['error' => $decoded['message'] ?? $decoded['error'] ?? 'Erreur Supabase', 'details' => $decoded, 'status' => $httpCode];
    }

    return is_array($decoded) ? $decoded : [];
}

// Retourne le premier élément d'une réponse Supabase.
function supabase_first(array $response): ?array
{
    if (!$response) {
        return null;
    }

    if (array_is_list($response)) {
        return $response[0] ?? null;
    }

    return $response;
}

// Vérifie si la réponse Supabase contient une erreur standardisée.
function supabase_has_error(array $response): bool
{
    return isset($response['error']);
}

// Extrait un message d'erreur lisible.
function supabase_error_message(array $response): string
{
    return (string) ($response['error'] ?? 'Erreur Supabase inconnue');
}

// Retourne uniquement une liste de lignes (tableaux associatifs) provenant de Supabase.
function supabase_rows(array $response): array
{
    if (!array_is_list($response)) {
        return [];
    }

    return array_values(array_filter($response, fn($row) => is_array($row)));
}

// Sécurise un texte simple.
function clean_text(?string $value): string
{
    return htmlspecialchars(trim((string) $value), ENT_QUOTES, 'UTF-8');
}

// Vérifie si une heure est comprise dans un intervalle.
function time_in_range(string $time, string $start, string $end): bool
{
    return strtotime($time) >= strtotime($start) && strtotime($time) < strtotime($end);
}

// Convertit une date AAAA-MM-JJ en jour de semaine anglais.
function english_day_from_date(string $date): string
{
    $map = [1 => 'MONDAY', 2 => 'TUESDAY', 3 => 'WEDNESDAY', 4 => 'THURSDAY', 5 => 'FRIDAY', 6 => 'SATURDAY'];
    $dayNumber = (int) (new DateTime($date))->format('N');
    return $map[$dayNumber] ?? 'SUNDAY';
}

// Formate une date pour l'interface tunisienne.
function format_date_fr(string $date): string
{
    $dt = new DateTime($date);
    return $dt->format('d/m/Y');
}

// Retourne le libellé français d'un statut de rendez-vous.
function labelStatut(?string $status): string
{
    $labels = [
        'PENDING' => 'En attente',
        'CONFIRMED' => 'Confirmé',
        'CANCELLED' => 'Annulé',
        'COMPLETED' => 'Terminé',
    ];

    return $labels[$status ?? ''] ?? (string) ($status ?? '');
}