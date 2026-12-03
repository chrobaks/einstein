<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$sessionStoragePath = sys_get_temp_dir() . '/einstein-test-sessions-' . bin2hex(random_bytes(6));
if (!mkdir($sessionStoragePath, 0700) && !is_dir($sessionStoragePath)) {
    throw new RuntimeException('Could not create temporary session storage for the test.');
}
session_save_path($sessionStoragePath);
$view = require $projectRoot . '/backend/bootstrap.php';
$sessionId = session_id();
session_write_close();
$solutionData = require $projectRoot . '/backend/data/solution/SolutionData.php';

function assertSameValue(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(sprintf(
            "%s\nExpected: %s\nActual: %s",
            $message,
            var_export($expected, true),
            var_export($actual, true),
        ));
    }
}

function requestGameEndpoint(string $endpointPath, array $payload, string $sessionId, string $sessionStoragePath): array
{
    $childCode = sprintf(
        '$endpoint = %s; session_save_path(%s); session_id(%s); $_POST = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR); '
        . '$_SERVER["CONTENT_TYPE"] = "application/json"; require $endpoint;',
        var_export($endpointPath, true),
        var_export($sessionStoragePath, true),
        var_export($sessionId, true),
    );
    $process = proc_open(
        [PHP_BINARY, '-r', $childCode],
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
    );

    if (!is_resource($process)) {
        throw new RuntimeException('Could not start the game endpoint process.');
    }

    fwrite($pipes[0], json_encode($payload, JSON_THROW_ON_ERROR));
    fclose($pipes[0]);
    $responseBody = stream_get_contents($pipes[1]);
    $errorOutput = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    if ($exitCode !== 0) {
        throw new RuntimeException(sprintf('The game endpoint failed: %s', trim($errorOutput)));
    }

    $response = json_decode($responseBody, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($response)) {
        throw new RuntimeException('The game endpoint returned an unexpected response.');
    }

    return $response;
}

function correctSolutionPayload(array $solution, string $variantId, string $attemptId): array
{
    $variantSolution = $solution['variants'][$variantId] ?? null;
    if (!is_array($variantSolution)) {
        throw new RuntimeException(sprintf('No solution data exists for puzzle variant "%s".', $variantId));
    }

    $payload = [
        'act' => 'solution',
        'puzzleVariantId' => $variantId,
        'gameAttemptId' => $attemptId,
    ];
    foreach ($variantSolution as $houseId => $items) {
        $payload[$houseId] = implode(',', $items);
    }

    return $payload;
}

function runGameAttemptTest(array $view, array $solutionData, string $projectRoot, string $sessionId, string $sessionStoragePath): void
{
    $attemptId = $view['gameAttemptId'] ?? null;
    $variantId = $view['puzzleVariantId'] ?? null;
    if (!is_string($attemptId) || $attemptId === '' || !is_string($variantId) || $variantId === '') {
        throw new RuntimeException('The bootstrap did not provide a game attempt ID and puzzle variant ID.');
    }

    $endpointPath = $projectRoot . '/backend/game.php';
    $correctPayload = correctSolutionPayload($solutionData, $variantId, $attemptId);
    $correctResult = requestGameEndpoint($endpointPath, $correctPayload, $sessionId, $sessionStoragePath);
    assertSameValue(0, $correctResult['errors'] ?? null, 'A correct board should have no placement errors.');
    assertSameValue(25, $correctResult['matches'] ?? null, 'A complete board should contain 25 checked items.');
    assertSameValue('solved', $correctResult['outcome'] ?? null, 'A correct attempt without help should be eligible.');

    $incorrectPayload = $correctPayload;
    $houseOneItems = explode(',', $incorrectPayload['house1']);
    $houseTwoItems = explode(',', $incorrectPayload['house2']);
    [$houseOneItems[0], $houseTwoItems[0]] = [$houseTwoItems[0], $houseOneItems[0]];
    $incorrectPayload['house1'] = implode(',', $houseOneItems);
    $incorrectPayload['house2'] = implode(',', $houseTwoItems);
    $incorrectResult = requestGameEndpoint($endpointPath, $incorrectPayload, $sessionId, $sessionStoragePath);
    assertSameValue(2, $incorrectResult['errors'] ?? null, 'Swapping two house assignments should produce two placement errors.');
    assertSameValue(25, $incorrectResult['matches'] ?? null, 'A complete but incorrect board should still check 25 items.');

    $newAttemptResult = requestGameEndpoint($endpointPath, [
        'act' => 'newAttempt',
        'gameAttemptId' => $attemptId,
        'language' => 'de',
    ], $sessionId, $sessionStoragePath);
    assertSameValue('attemptCreated', $newAttemptResult['code'] ?? null, 'A new attempt should be created successfully.');
    assertSameValue(false, $newAttemptResult['puzzleVariantId'] === $variantId, 'A retry should receive a different puzzle variant.');
    assertSameValue(true, isset($newAttemptResult['translations']['de'], $newAttemptResult['translations']['en']), 'A new attempt should return both language dictionaries.');

    $newAttemptId = $newAttemptResult['gameAttemptId'] ?? null;
    $newVariantId = $newAttemptResult['puzzleVariantId'] ?? null;
    if (!is_string($newAttemptId) || !is_string($newVariantId)) {
        throw new RuntimeException('The new attempt response did not contain valid IDs.');
    }

    $helpResult = requestGameEndpoint($endpointPath, [
        'act' => 'markHelpUsed',
        'gameAttemptId' => $newAttemptId,
    ], $sessionId, $sessionStoragePath);
    assertSameValue('helpUsedRecorded', $helpResult['code'] ?? null, 'Using the game help should be stored for the current attempt.');

    $helpSolvedResult = requestGameEndpoint(
        $endpointPath,
        correctSolutionPayload($solutionData, $newVariantId, $newAttemptId),
        $sessionId,
        $sessionStoragePath,
    );
    assertSameValue('solvedWithHelp', $helpSolvedResult['outcome'] ?? null, 'A correct attempt using help should be classified accordingly.');

    $registrationResult = requestGameEndpoint($endpointPath, [
        'act' => 'userForm',
        'gameAttemptId' => $newAttemptId,
    ], $sessionId, $sessionStoragePath);
    assertSameValue('notEligible', $registrationResult['code'] ?? null, 'An attempt solved with help must not enter the Hall of Fame.');

    $missingAttemptResult = requestGameEndpoint($endpointPath, [
        'act' => 'solution',
        'puzzleVariantId' => $variantId,
    ], $sessionId, $sessionStoragePath);
    assertSameValue('missingGameAttemptId', $missingAttemptResult['code'] ?? null, 'A missing attempt ID should return a JSON error response.');

    $unknownVariantResult = requestGameEndpoint($endpointPath, [
        'act' => 'solution',
        'puzzleVariantId' => 'unknown-variant',
        'gameAttemptId' => $attemptId,
    ], $sessionId, $sessionStoragePath);
    assertSameValue('unknownPuzzleVariantId', $unknownVariantResult['code'] ?? null, 'An unknown variant ID should return a stable JSON error code.');
}

try {
    runGameAttemptTest($view, $solutionData, $projectRoot, $sessionId, $sessionStoragePath);
    fwrite(STDOUT, "PASS: game attempts, variant refresh, help tracking, and Hall of Fame eligibility.\n");
} catch (Throwable $exception) {
    fwrite(STDERR, sprintf("FAIL: %s\n", $exception->getMessage()));
    exit(1);
} finally {
    foreach (glob($sessionStoragePath . '/sess_*') ?: [] as $sessionFile) {
        unlink($sessionFile);
    }
    rmdir($sessionStoragePath);
}
