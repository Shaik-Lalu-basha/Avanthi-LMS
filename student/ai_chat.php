<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

header('Content-Type: application/json; charset=utf-8');

function aiJsonResponse(array $payload, int $status = 200): never {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    aiJsonResponse(['error' => 'Only POST requests are supported.'], 405);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body) || !verifyCsrfToken($body['csrf_token'] ?? '')) {
    aiJsonResponse(['error' => 'Your session token is invalid. Refresh the page and try again.'], 403);
}

$question = trim((string)($body['message'] ?? ''));
$conversationId = (int)($body['conversation_id'] ?? 0);
$studentId = (int)$_SESSION['user_id'];

if ($question === '' || mb_strlen($question) > 12000) {
    aiJsonResponse(['error' => 'Please enter a question up to 12,000 characters.'], 422);
}

$conversation = null;
if ($conversationId > 0) {
    $conversationStmt = $pdo->prepare('SELECT id, title FROM ai_conversations WHERE id = ? AND student_id = ?');
    $conversationStmt->execute([$conversationId, $studentId]);
    $conversation = $conversationStmt->fetch();
}

if (!$conversation) {
    $title = mb_strimwidth(preg_replace('/\s+/', ' ', $question), 0, 78, '...');
    $createConversation = $pdo->prepare('INSERT INTO ai_conversations (student_id, title) VALUES (?, ?)');
    $createConversation->execute([$studentId, $title ?: 'New coding conversation']);
    $conversationId = (int)$pdo->lastInsertId();
    $conversation = ['id' => $conversationId, 'title' => $title ?: 'New coding conversation'];
}

$historyStmt = $pdo->prepare("SELECT role, content FROM ai_messages WHERE conversation_id = ? ORDER BY id DESC LIMIT 20");
$historyStmt->execute([$conversationId]);
$history = array_reverse($historyStmt->fetchAll());

function localAiWords(string $text): array {
    $text = strtolower((string)preg_replace('/[^a-z0-9+#.]+/i', ' ', $text));
    $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
    $stopWords = ['a', 'about', 'an', 'and', 'are', 'can', 'do', 'for', 'how', 'i', 'in', 'is', 'me', 'of', 'on', 'please', 'the', 'this', 'to', 'what', 'with', 'you'];
    return array_values(array_unique(array_filter($words, static fn(string $word): bool => strlen($word) > 1 && !in_array($word, $stopWords, true))));
}

function localAiExcerpt(string $text, array $words): string {
    $text = trim((string)preg_replace('/\s+/', ' ', strip_tags($text)));
    if ($text === '') return '';
    $position = 0;
    foreach ($words as $word) {
        $found = stripos($text, $word);
        if ($found !== false) {
            $position = max(0, $found - 100);
            break;
        }
    }
    $excerpt = trim(substr($text, $position, 420));
    return ($position > 0 ? '... ' : '') . $excerpt . (strlen($text) > $position + 420 ? '...' : '');
}

function organizationAiAnswer(string $question): ?string {
    $normalizedQuestion = strtolower($question);
    $asksAboutLmsCreator = preg_match('/\b(who|which).*(develop|design|creat).*(lms|platform|system)|\b(develop|design|creat).*(lms|platform|system)/i', $question);
    $asksAboutEth = preg_match('/escort\s+tech\s+hub|\beth\b/i', $question);
    $asksAboutFounder = preg_match('/shaik\s+lalu\s+basha|lalu\s+basha|shaik\s+lalu|\blalu\b|\blal\b/i', $question);

    if ($asksAboutLmsCreator) {
        return 'This LMS is designed and developed by Avanthi Groups.';
    }

    if ($asksAboutEth) {
        return "Escort Tech Hub (ETH) is a technology-driven innovation initiative and startup founded and created by Shaik Lalu Basha. ETH focuses on empowering students, building future leaders, developing technology solutions, and transforming innovative ideas into real-world impact.\n\nIts work includes technical training, programming and skill development, software and website development, mobile applications, artificial intelligence solutions, innovation programs, hackathons, technical events, mentorship, and entrepreneurship support.\n\nVision: Empowering Innovation • Building Future Leaders • Transforming Ideas into Reality";
    }

    if ($asksAboutFounder) {
        return "Escort Tech Hub (ETH) is a technology and innovation initiative focused on creating opportunities for students and young innovators. Its mission is to empower students through technical training, programming, software development, AI solutions, innovation programs, hackathons, mentorship, and entrepreneurship support.\n\nShaik Lalu Basha is the Founder and Creator of Escort Tech Hub (ETH). He is a technology enthusiast, software developer, innovator, and entrepreneur focused on supporting students, encouraging innovation, developing practical solutions, and creating opportunities for young talent.\n\nOfficial contact: +91 79934 17685 | founder.escorttechhub@gmail.com";
    }

    return null;
}

function localAiAnswer(PDO $pdo, string $question, int $studentId): string {
    $questionWords = localAiWords($question);
    $organizationAnswer = organizationAiAnswer($question);
    if ($organizationAnswer !== null) return $organizationAnswer;

    if (preg_match('/\b(hello|hi|hey|help|what can you do)\b/i', $question)) {
        return "I am the Avanthi Group AI Assistant. I can explain topics from your courses and lessons, point you to coding problems, tutorials, and quizzes, and help you understand an error when it matches platform content. Ask about a lesson title, course, programming concept, or coding problem. I do not answer unrelated general questions.";
    }

    $documents = [];
    $queries = [
        ['SELECT c.title, c.module, c.description FROM courses c INNER JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ?', [$studentId], 'Course'],
        ['SELECT c.title, c.module, l.title AS item_title, l.description, l.concept, l.syntax, l.coding_task FROM lessons l INNER JOIN courses c ON c.id = l.course_id INNER JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ?', [$studentId], 'Lesson'],
        ['SELECT module, title, content FROM tutorials', [], 'Tutorial'],
        ['SELECT title, statement, difficulty, input_format, output_format FROM coding_problems WHERE is_active = 1', [], 'Coding problem'],
        ['SELECT c.title AS course_title, q.title, q.description, q.difficulty FROM quizzes q INNER JOIN courses c ON c.id = q.course_id', [], 'Quiz'],
    ];
    foreach ($queries as [$sql, $parameters, $type]) {
        $statement = $pdo->prepare($sql);
        $statement->execute($parameters);
        foreach ($statement->fetchAll() as $row) {
            $title = (string)($row['item_title'] ?? $row['title'] ?? '');
            $content = implode(' ', array_filter($row, 'is_string'));
            $documentWords = localAiWords($title . ' ' . $content);
            $score = count(array_intersect($questionWords, $documentWords));
            if ($score > 0) $documents[] = compact('score', 'type', 'title', 'content');
        }
    }
    usort($documents, static fn(array $left, array $right): int => $right['score'] <=> $left['score']);
    if (!$documents) {
        return "I could not find that topic in your enrolled learning content. I can help with the courses, lessons, tutorials, coding problems, and quizzes available on this platform. Try including a course or lesson name, such as ‘explain variables’ or ‘give me a hint for this coding problem’.";
    }
    $answer = "Here is what I found in your learning platform:\n\n";
    foreach (array_slice($documents, 0, 3) as $document) {
        $answer .= $document['type'] . ': ' . $document['title'] . "\n" . localAiExcerpt($document['content'], $questionWords) . "\n\n";
    }
    $answer .= "Use the linked course or lesson page for the full material. Ask a more specific follow-up if you want an explanation, example, or hint.";
    return trim($answer);
}

$answer = localAiAnswer($pdo, $question, $studentId);

$pdo->beginTransaction();
try {
    $saveMessage = $pdo->prepare('INSERT INTO ai_messages (conversation_id, role, content) VALUES (?, ?, ?)');
    $saveMessage->execute([$conversationId, 'user', $question]);
    $saveMessage->execute([$conversationId, 'assistant', $answer]);
    $pdo->prepare('UPDATE ai_conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = ? AND student_id = ?')->execute([$conversationId, $studentId]);
    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    aiJsonResponse(['error' => 'The answer was generated but could not be saved. Please try again.'], 500);
}

aiJsonResponse([
    'conversation_id' => $conversationId,
    'conversation_title' => $conversation['title'],
    'answer' => $answer,
]);