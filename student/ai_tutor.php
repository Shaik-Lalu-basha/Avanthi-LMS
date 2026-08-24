<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
$activePage = 'ai_tutor';
$studentId = (int)$_SESSION['user_id'];

$conversationStmt = $pdo->prepare('SELECT id, title, updated_at FROM ai_conversations WHERE student_id = ? ORDER BY updated_at DESC, id DESC LIMIT 30');
$conversationStmt->execute([$studentId]);
$conversations = $conversationStmt->fetchAll();
$selectedConversationId = (int)($_GET['conversation_id'] ?? 0);
$messages = [];
if ($selectedConversationId > 0) {
    $messageStmt = $pdo->prepare('SELECT role, content FROM ai_messages WHERE conversation_id = ? AND EXISTS (SELECT 1 FROM ai_conversations WHERE id = ? AND student_id = ?) ORDER BY id');
    $messageStmt->execute([$selectedConversationId, $selectedConversationId, $studentId]);
    $messages = $messageStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TechVerse AI | AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.ai-shell{display:grid;grid-template-columns:260px minmax(0,1fr);gap:18px;min-height:calc(100vh - 170px)}
.ai-history,.ai-chat{background:#fff;border:1px solid #e6e9f3;border-radius:16px;box-shadow:var(--shadow-card)}
.ai-history{padding:14px}.ai-history-head{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:12px}.ai-history-list{display:flex;flex-direction:column;gap:6px}.ai-history-item{display:block;padding:11px;border-radius:10px;font-size:13px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.ai-history-item:hover,.ai-history-item.active{background:#eef2ff;color:var(--primary);font-weight:600}
.ai-chat{display:flex;flex-direction:column;overflow:hidden}.ai-chat-head{padding:20px 24px;border-bottom:1px solid #edf0f7;display:flex;justify-content:space-between;align-items:center;gap:12px}.ai-chat-head h2{font-size:20px}.ai-status{font-size:12px;color:var(--success);display:flex;align-items:center;gap:6px}.ai-status i{font-size:8px}.ai-messages{flex:1;padding:26px;overflow-y:auto;min-height:430px;background:linear-gradient(180deg,#fbfcff,#f7f9ff)}.ai-message{display:flex;gap:11px;margin-bottom:20px;max-width:820px}.ai-message.user{margin-left:auto;flex-direction:row-reverse}.ai-avatar{width:32px;height:32px;flex:0 0 32px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:var(--gradient-main);color:#fff}.ai-message.user .ai-avatar{background:var(--dark-2)}.ai-bubble{padding:13px 16px;border-radius:14px;background:#fff;border:1px solid #e5e8f2;white-space:pre-wrap;word-break:break-word;line-height:1.65;font-size:14px}.ai-message.user .ai-bubble{background:#edf0ff;border-color:#dce2ff}.ai-compose{padding:16px 20px;border-top:1px solid #edf0f7;background:#fff}.ai-compose textarea{width:100%;resize:none;min-height:72px;border:1px solid #dfe4f0;border-radius:12px;padding:12px;font:inherit;font-size:14px}.ai-compose-row{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:10px}.ai-compose small{color:var(--text-muted)}.ai-empty{text-align:center;max-width:560px;margin:55px auto;color:var(--text-muted)}.ai-empty i{font-size:42px;color:var(--primary);margin-bottom:14px}.ai-suggestions{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:18px}.ai-suggestion{border:1px solid #dfe4f0;background:#fff;border-radius:999px;padding:8px 12px;color:var(--dark);cursor:pointer;font-size:12px}.ai-suggestion:hover{border-color:var(--primary);color:var(--primary)}
@media(max-width:850px){.ai-shell{grid-template-columns:1fr}.ai-history{min-height:auto}.ai-history-list{flex-direction:row;overflow-x:auto}.ai-history-item{min-width:180px}.ai-messages{min-height:400px;padding:18px}.ai-chat-head{padding:16px}.ai-compose{padding:12px}}
</style>
</head>
<body>
<div class="dashboard">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<main class="main-content">
  <div class="topbar"><div><i class="fa-solid fa-bars menu-toggle-dash"></i><h1><i class="fa-solid fa-robot"></i> Avanthi Group AI Assistant</h1><p>Your learning assistant for the courses, lessons, problems, and quizzes on this platform.</p></div></div>
  <div class="ai-shell" id="aiApp" data-csrf="<?= e(generateCsrfToken()) ?>" data-endpoint="ai_chat.php" data-conversation-id="<?= $selectedConversationId ?>">
    <aside class="ai-history">
      <div class="ai-history-head"><strong>Chat history</strong><button type="button" class="btn btn-primary btn-sm" id="newChat"><i class="fa-solid fa-plus"></i> New chat</button></div>
      <div class="ai-history-list" id="historyList">
        <?php foreach ($conversations as $conversation): ?><a class="ai-history-item <?= $selectedConversationId === (int)$conversation['id'] ? 'active' : '' ?>" href="?conversation_id=<?= (int)$conversation['id'] ?>" title="<?= e($conversation['title']) ?>"><i class="fa-regular fa-message"></i> <?= e($conversation['title']) ?></a><?php endforeach; ?>
        <?php if (!$conversations): ?><p style="font-size:13px;color:var(--text-muted);padding:8px;">Your conversations will appear here.</p><?php endif; ?>
      </div>
    </aside>
    <section class="ai-chat">
      <div class="ai-chat-head"><div><h2>Ask your coding mentor</h2><span class="ai-status"><i class="fa-solid fa-circle"></i> Ready to help</span></div><span class="badge badge-info">Learning mode</span></div>
      <div class="ai-messages" id="messages" aria-live="polite">
        <?php if ($messages): foreach ($messages as $message): ?><div class="ai-message <?= $message['role'] === 'user' ? 'user' : '' ?>"><div class="ai-avatar"><i class="fa-solid <?= $message['role'] === 'user' ? 'fa-user' : 'fa-robot' ?>"></i></div><div class="ai-bubble"><?= e($message['content']) ?></div></div><?php endforeach; else: ?><div class="ai-empty" id="emptyState"><i class="fa-solid fa-brain"></i><h2>Build your coding confidence</h2><p>Ask for a simple explanation, paste an error, or work through a DSA problem step by step.</p><div class="ai-suggestions"><button class="ai-suggestion" type="button">Explain recursion in Python</button><button class="ai-suggestion" type="button">Debug this code</button><button class="ai-suggestion" type="button">Give me a DSA hint</button></div></div><?php endif; ?>
      </div>
      <form class="ai-compose" id="chatForm"><textarea id="messageInput" maxlength="12000" placeholder="Ask about your learning content..." required></textarea><div class="ai-compose-row"><small>Answers use content available in this platform.</small><button class="btn btn-primary" type="submit" id="sendButton"><i class="fa-solid fa-paper-plane"></i> Send</button></div></form>
    </section>
  </div>
</main>
</div>
<script src="../assets/js/ai-tutor.js"></script><script src="../assets/js/main.js"></script>
</body>
</html>