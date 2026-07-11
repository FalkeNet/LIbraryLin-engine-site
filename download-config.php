<?php
// download-config.php
// Gera um config.json com o idioma escolhido no site.
// O app (app.py) lê esse arquivo na mesma pasta do executável pra saber
// em qual idioma abrir a interface.

$idiomas_permitidos = ['pt-br', 'en', 'de'];

$lang = $_GET['lang'] ?? 'pt-br';
if (!in_array($lang, $idiomas_permitidos, true)) {
    $lang = 'pt-br';
}

$config = json_encode(['language' => $lang], JSON_PRETTY_PRINT);

header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="config.json"');
header('Content-Length: ' . strlen($config));

echo $config;
