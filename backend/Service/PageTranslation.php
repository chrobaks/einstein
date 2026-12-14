<?php

declare(strict_types=1);

namespace Backend\Service;

final class PageTranslation
{
    public function __construct(
        private readonly array $translations,
        private readonly array $fallback,
    ) {}

    public function text(string $key): string
    {
        return htmlspecialchars($this->lookup($key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function span(string $key): string
    {
        return sprintf('<span data-trans-key="%s">%s</span>', htmlspecialchars($key), $this->text($key));
    }

    // Only use for trusted editorial markup from PuzzleData.php.
    public function htmlSpan(string $key): string
    {
        return sprintf('<span data-trans-html="%s">%s</span>', htmlspecialchars($key), $this->lookup($key));
    }

    private function lookup(string $key): string
    {
        $parts = explode('.', $key);
        foreach ([$this->translations, $this->fallback] as $value) {
            foreach ($parts as $part) {
                if (!is_array($value) || !isset($value[$part])) {
                    continue 2;
                }
                $value = $value[$part];
            }
            if (is_string($value)) {
                return $value;
            }
        }

        return $key;
    }
}
