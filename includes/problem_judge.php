<?php
/**
 * Lightweight Python code runner for coding practice problems.
 * This is intentionally simple and focused on classroom use.
 */

function normalizeJudgeOutput(string $value): string {
    $value = str_replace("\r\n", "\n", $value);
    $value = str_replace("\r", "\n", $value);
    return trim($value);
}

function runPythonSubmission(string $code, string $inputData): array {
    $tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'slb_problem_' . uniqid('', true);
    if (!mkdir($tmpDir, 0777, true) && !is_dir($tmpDir)) {
        return [
            'passed' => false,
            'output' => '',
            'error' => 'Unable to create temporary execution directory.',
            'exit_code' => 1,
        ];
    }

    $studentCodeFile = $tmpDir . DIRECTORY_SEPARATOR . 'solution.py';
    $inputFile = $tmpDir . DIRECTORY_SEPARATOR . 'input.txt';
    $runnerFile = $tmpDir . DIRECTORY_SEPARATOR . 'runner.py';

    file_put_contents($studentCodeFile, $code);
    file_put_contents($inputFile, $inputData);

    $runnerCode = <<<'PY'
import contextlib
import io
import os
import runpy
import sys
import traceback

buffer = io.StringIO()
input_path = os.path.join(os.path.dirname(__file__), "input.txt")
if os.path.exists(input_path):
    with open(input_path, "r", encoding="utf-8") as handle:
        sys.stdin = io.StringIO(handle.read())

with contextlib.redirect_stdout(buffer), contextlib.redirect_stderr(buffer):
    try:
        runpy.run_path(os.path.join(os.path.dirname(__file__), "solution.py"), run_name="__main__")
    except SystemExit:
        pass
    except Exception:
        traceback.print_exc(file=buffer)

sys.stdout.write(buffer.getvalue())
PY;
    file_put_contents($runnerFile, $runnerCode);

    $pythonBinary = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'python' : 'python3';
    $command = [$pythonBinary, $runnerFile, $inputFile];

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $process = proc_open($command, $descriptors, $pipes, $tmpDir, [
        'PYTHONDONTWRITEBYTECODE' => '1',
        'PYTHONIOENCODING' => 'utf-8',
    ]);

    if (!is_resource($process)) {
        @unlink($studentCodeFile);
        @unlink($inputFile);
        @unlink($runnerFile);
        @rmdir($tmpDir);
        return [
            'passed' => false,
            'output' => '',
            'error' => 'The Python interpreter is not available on this server.',
            'exit_code' => 1,
        ];
    }

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    @unlink($studentCodeFile);
    @unlink($inputFile);
    @unlink($runnerFile);
    @rmdir($tmpDir);

    return [
        'passed' => false,
        'output' => normalizeJudgeOutput((string) $stdout),
        'error' => normalizeJudgeOutput((string) $stderr),
        'exit_code' => $exitCode,
    ];
}
