<?php

function sanitizeText(string $txt): string {
    $txt = trim($txt);
    $txt = strip_tags($txt);
    $txt = preg_replace('/[\x00-\x1F\x7F]/u', '', $txt);
    if (strlen($txt) > 2000) $txt = substr($txt, 0, 2000);
    return $txt;
}


function iaModerate(string $txt): array {
    $clean = sanitizeText($txt);

    if ($clean === '') {
        return ['ok' => false, 'filtered' => false, 'text' => ''];
    }

    $lower = mb_strtolower($clean, 'UTF-8');

    $hasUrl = preg_match('/https?:\/\/|www\./i', $clean) === 1;

    $badWords = [
        'connard','conne','salope','pute','enculé','fdp','nique','merde',
        'raciste','hitler','nazi'
    ];

    $filtered = false;
    foreach ($badWords as $w) {
        if (mb_strpos($lower, $w) !== false) {
            $filtered = true;
            $clean = preg_replace('/' . preg_quote($w, '/') . '/iu', '***', $clean);
        }
    }

    if ($hasUrl) {
        $filtered = true;
        $clean = preg_replace('/https?:\/\/\S+/i', '[lien retiré]', $clean);
        $clean = preg_replace('/www\.\S+/i', '[lien retiré]', $clean);
    }

    if (preg_match('/(.)\1{8,}/u', $clean)) {
        $filtered = true;
        $clean = preg_replace('/(.)\1{8,}/u', '$1$1$1', $clean);
    }

    return ['ok' => true, 'filtered' => $filtered, 'text' => $clean];
}
