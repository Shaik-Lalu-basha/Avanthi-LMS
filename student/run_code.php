<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');
header('Content-Type: application/json');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$code = trim($data['code'] ?? '');
$csrfToken = trim($data['csrf_token'] ?? '');

if (!verifyCsrfToken($csrfToken)) {
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token.']);
    exit;
}

if ($code === '') {
    echo json_encode(['success' => false, 'message' => 'No code provided.']);
    exit;
}

// Only allow plain Python code without dangerous shell characters or file access.
if (preg_match('/\b(import|open|exec|eval|sys|subprocess|socket|os|shutil|pathlib|pickle|ctypes|multiprocessing|threading)\b/i', $code)) {
    echo json_encode(['success' => false, 'message' => 'Your code contains restricted keywords and cannot be executed here.']);
    exit;
}

$allowedTemp = sys_get_temp_dir();
$filename = tempnam($allowedTemp, 'slb_python_');
if (!$filename) {
    echo json_encode(['success' => false, 'message' => 'Failed to create a temporary execution file.']);
    exit;
}

file_put_contents($filename . '.py', $code);
$pythonFile = $filename . '.py';
$outputFile = $filename . '.out';

$cmd = 'python ' . escapeshellarg($pythonFile);
$descriptors = [
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w']
];

$process = proc_open($cmd, $descriptors, $pipes, null, null);
if (is_resource($process)) {
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    $returnValue = proc_close($process);

    unlink($pythonFile);

    if ($returnValue !== 0) {
        echo json_encode(['success' => false, 'error' => trim($stderr ?: $stdout)]);
    } else {
        echo json_encode(['success' => true, 'stdout' => trim($stdout)]);
    }
    exit;
}

unlink($pythonFile);
echo json_encode(['success' => false, 'message' => 'Code execution failed to start.']);
