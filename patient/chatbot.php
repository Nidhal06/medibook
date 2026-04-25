<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chatbot IA | MediBook</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script defer src="/assets/js/main.js"></script>
    <script defer src="/assets/js/chatbot.js"></script>
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="page chat-shell">
        <div class="chat-header container">
            <h1 style="margin:0;">Assistant MediBook 🤖</h1>
            <p class="form-help" style="margin:4px 0 0;">Répond en français et conserve l’historique de votre session.</p>
        </div>
        <div class="chat-messages container" id="chatMessages"></div>
        <div class="chat-inputbar">
            <div class="container">
                <form id="chatForm" class="grid" style="grid-template-columns:1fr auto; gap:12px; align-items:end;">
                    <textarea id="chatInput" class="form-textarea" rows="2" placeholder="Écrivez votre message..." required></textarea>
                    <button class="btn btn-primary" type="submit">Envoyer</button>
                </form>
            </div>
        </div>
    </main>
</body>

</html>