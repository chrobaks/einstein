<?php

declare(strict_types=1);

function renderPage(string $language): DOMDocument
{
    $_GET['lang'] = $language;
    ob_start();
    require dirname(__DIR__) . '/index.php';
    $document = new DOMDocument();
    $document->loadHTML(ob_get_clean(), LIBXML_NONET | LIBXML_NOERROR);

    return $document;
}

session_save_path(sys_get_temp_dir());
foreach (['de' => 'de', 'en' => 'en', 'xx' => 'de'] as $requested => $expected) {
    $document = renderPage($requested);
    $xpath = new DOMXPath($document);
    if ($document->documentElement->getAttribute('lang') !== $expected) {
        throw new RuntimeException("Unexpected language for $requested.");
    }

    $json = $xpath->evaluate('string(//script[@type="application/json"])');
    $dictionary = json_decode($json, true, flags: JSON_THROW_ON_ERROR)[$expected];
    $nodes = $xpath->query('//*[@data-trans-key or @data-trans-html]');
    $clues = 0;
    foreach ($nodes as $node) {
        $html = $node->hasAttribute('data-trans-html');
        $key = $node->getAttribute($html ? 'data-trans-html' : 'data-trans-key');
        $value = $dictionary;
        foreach (explode('.', $key) as $part) {
            $value = $value[$part];
        }
        $actual = $node->textContent;
        if ($html) {
            $actual = '';
            foreach ($node->childNodes as $child) {
                $actual .= $document->saveHTML($child);
            }
        }
        if ($actual === '' || $actual !== $value) {
            throw new RuntimeException("Incorrect server-rendered text for $expected / $key.");
        }
        if (str_starts_with($key, 'game.clues.') && str_contains($key, '.items.')) {
            ++$clues;
        }
    }
    if ($clues !== 15 || !$xpath->evaluate('boolean(//title[text()] and //*[@data-trans-key="landing.legend"][text()])')) {
        throw new RuntimeException('Missing page title, introduction or puzzle clues.');
    }
}
session_destroy();
echo "PASS: server-rendered puzzle translations and language fallback.\n";
