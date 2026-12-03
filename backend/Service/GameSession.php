<?php

declare(strict_types=1);

namespace Backend\Service;

final class GameSession
{
    private const SESSION_KEY = 'einstein_game_attempts';
    private const MAX_ATTEMPTS = 20;

    public static function createAttempt(string $puzzleVariantId): string
    {
        self::startSession();

        $attemptId = bin2hex(random_bytes(16));
        $_SESSION[self::SESSION_KEY][$attemptId] = [
            'puzzleVariantId' => $puzzleVariantId,
            'helpUsed' => false,
            'solved' => false,
        ];

        while (count($_SESSION[self::SESSION_KEY]) > self::MAX_ATTEMPTS) {
            array_shift($_SESSION[self::SESSION_KEY]);
        }

        return $attemptId;
    }

    public static function getAttempt(string $attemptId): ?array
    {
        self::startSession();

        $attempt = $_SESSION[self::SESSION_KEY][$attemptId] ?? null;

        return is_array($attempt) ? $attempt : null;
    }

    public static function markHelpUsed(string $attemptId): bool
    {
        self::startSession();

        if (!isset($_SESSION[self::SESSION_KEY][$attemptId])) {
            return false;
        }

        $_SESSION[self::SESSION_KEY][$attemptId]['helpUsed'] = true;

        return true;
    }

    public static function markSolved(string $attemptId): bool
    {
        self::startSession();

        if (!isset($_SESSION[self::SESSION_KEY][$attemptId])) {
            return false;
        }

        $_SESSION[self::SESSION_KEY][$attemptId]['solved'] = true;

        return true;
    }

    private static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION[self::SESSION_KEY]) || !is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }
}
