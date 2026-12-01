<?php
declare(strict_types=1);

$caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$arquivoPublico = is_string($caminho) ? realpath(__DIR__ . $caminho) : false;
$diretorioPublico = realpath(__DIR__);

if (
    $arquivoPublico !== false
    && $diretorioPublico !== false
    && strncmp($arquivoPublico, $diretorioPublico . DIRECTORY_SEPARATOR, strlen($diretorioPublico . DIRECTORY_SEPARATOR)) === 0
    && is_file($arquivoPublico)
) {
    return false;
}

require __DIR__ . '/index.php';
