<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$sessionId = trim((string) ($_GET['session_id'] ?? ''));
if ($sessionId === '') {
    json_response(['error' => 'session_id requis'], 422);
}

$messages = supabase_request('GET', '/chat_messages?session_id=eq.' . urlencode($sessionId) . '&order=created_at.asc&select=*');
if (supabase_has_error($messages)) {
    json_response(['error' => 'Impossible de charger l\'historique', 'details' => supabase_error_message($messages)], 502);
}

json_response(['success' => true, 'data' => supabase_rows($messages)]);
