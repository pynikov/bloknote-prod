<?php
/**
 * Общие вспомогательные функции сайта.
 * Сейчас здесь только фильтр wrap_external_links(), но при
 * необходимости добавляйте другие универсальные функции.
 */

/**
 * Оборачивает все внешние <a>…</a> в <noindex>…</noindex>
 * и дописывает rel="nofollow".
 *
 * Подключается как callback для ob_start().
 *
 * @param string $html Готовый HTML страницы
 * @return string      Модифицированный HTML
 */
function wrap_external_links(string $html): string
{
    $internalHost = preg_replace('#^www\.#i', '', $_SERVER['HTTP_HOST'] ?? '');
    $whitelist = ['chart.googleapis.com', 'www.gstatic.com'];

    /* —–– 1. временно &laquo;прячем&raquo; все <script>…</script>, чтобы их не ковырял DOM  */
    $scripts   = [];
    $html = preg_replace_callback(
        '#<script\b[^>]*>.*?</script>#is',
        function ($m) use (&$scripts) {
            $key = '__SCRIPT_BLOCK_' . count($scripts) . '__';
            $scripts[$key] = $m[0];
            return $key;               // вместо скрипта — заглушка
        },
        $html
    );

    /* —–– 2. работаем с остальным HTML как раньше — только с <a>  */
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html,
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    foreach ($dom->getElementsByTagName('a') as $a) {
        $href = $a->getAttribute('href');
        if (stripos($href, 'http') !== 0) continue;

        $host = preg_replace('#^www\.#i', '', parse_url($href, PHP_URL_HOST));
        if (!$host || $host === $internalHost || in_array($host, $whitelist, true)) continue;

        $rel = trim($a->getAttribute('rel') . ' nofollow');
        $a->setAttribute('rel', $rel);

        $wrapper = $dom->createElement('noindex');
        $a->parentNode->replaceChild($wrapper, $a);
        $wrapper->appendChild($a);
    }

    /* —–– 3. получаем HTML и возвращаем на место исходные <script>‑блоки  */
    $out = $dom->saveHTML();

    // а) вернули скрипты
    $out = str_replace(array_keys($scripts), array_values($scripts), $out);

    // б) раскодировали HTML‑entities ТОЛЬКО внутри этих скриптов
    $out = preg_replace_callback(
        '#<script\b[^>]*>.*?</script>#is',
        fn($m) => html_entity_decode($m[0], ENT_NOQUOTES, 'UTF-8'),
        $out
    );

    return $out;
}