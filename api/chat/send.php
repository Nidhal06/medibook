<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$data = request_data();
$message = clean_text($data['message'] ?? '');
$sessionId = trim((string) ($data['session_id'] ?? ''));

if ($message === '' || $sessionId === '') {
    json_response(['error' => 'Message et session requis'], 422);
}

$saveUserMessage = supabase_request('POST', '/chat_messages', [
    'user_id' => $_SESSION['user_id'],
    'role' => 'USER',
    'content' => $message,
    'session_id' => $sessionId,
]);

if (supabase_has_error($saveUserMessage)) {
    json_response(['error' => 'Impossible d\'enregistrer votre message', 'details' => supabase_error_message($saveUserMessage)], 502);
}

$historyResponse = supabase_request('GET', '/chat_messages?session_id=eq.' . urlencode($sessionId) . '&order=created_at.desc&limit=10&select=role,content');
$history = supabase_has_error($historyResponse) ? [] : array_reverse(supabase_rows($historyResponse));

$messages = [[
    'role' => 'system',
    'content' => 'Tu es un assistant médical tunisien amical. Tu aides les patients à comprendre leurs rendez-vous et à répondre à leurs questions de santé. Tu réponds TOUJOURS en français. Tu ne poses pas de diagnostic médical.'
]];

foreach ($history as $item) {
    if (($item['role'] ?? '') === 'USER') {
        $messages[] = ['role' => 'user', 'content' => $item['content'] ?? ''];
    } elseif (($item['role'] ?? '') === 'ASSISTANT') {
        $messages[] = ['role' => 'assistant', 'content' => $item['content'] ?? ''];
    }
}

$messages[] = ['role' => 'user', 'content' => $message];

$reply = 'Désolé, l’assistant est temporairement indisponible. Réessayez plus tard.';
$groqIssue = null;

$payload = json_encode([
    'model' => GROQ_MODEL,
    'messages' => $messages,
    'max_tokens' => 500,
], JSON_UNESCAPED_UNICODE);

$ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . GROQ_API_KEY,
        'Content-Type: application/json',
    ],
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 40,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$response = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$errno = curl_errno($ch);
$error = curl_error($ch);
// Depuis PHP 8.0, curl_close n'a plus d'effet. On évite l'appel pour rester compatible PHP 8.5+.

$isSslCertError = $response === false
    && (
        $errno === CURLE_SSL_CONNECT_ERROR
        || stripos($error, 'SSL certificate') !== false
        || stripos($error, 'certificate verify failed') !== false
    );

if ($isSslCertError) {
    curl_setopt_array($ch, [
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
}

if ($response === false) {
    $groqIssue = 'cURL: ' . ($error !== '' ? $error : 'erreur inconnue');
} else {
    $decoded = json_decode($response, true);

    if (!is_array($decoded)) {
        $groqIssue = 'Réponse IA invalide (JSON illisible)';
    } elseif ($httpCode >= 400) {
        $apiError = $decoded['error']['message'] ?? null;
        $groqIssue = 'HTTP ' . $httpCode . ($apiError ? ' - ' . $apiError : ' - erreur API IA');
    } else {
        $generated = trim((string) ($decoded['choices'][0]['message']['content'] ?? ''));
        if ($generated !== '') {
            $reply = $generated;
        } else {
            $groqIssue = 'Réponse IA vide';
        }
    }
}

if ($groqIssue !== null) {
    error_log('Chatbot Groq indisponible: ' . $groqIssue);
}

$saveAssistantMessage = supabase_request('POST', '/chat_messages', [
    'user_id' => $_SESSION['user_id'],
    'role' => 'ASSISTANT',
    'content' => $reply,
    'session_id' => $sessionId,
]);

if (supabase_has_error($saveAssistantMessage)) {
    json_response(['error' => 'Réponse générée mais impossible de la sauvegarder', 'details' => supabase_error_message($saveAssistantMessage)], 502);
}

json_response([
    'success' => true,
    'reply' => $reply,
    'assistant_unavailable' => $groqIssue !== null,
    'error_detail' => $groqIssue,
]);
