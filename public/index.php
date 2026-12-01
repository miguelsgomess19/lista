<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

spl_autoload_register(static function (string $class): void {
    $prefixo = 'App\\Controllers\\';

    if (strncmp($class, $prefixo, strlen($prefixo)) !== 0) {
        return;
    }

    $nomeDaClasse = substr($class, strlen($prefixo));
    if ($nomeDaClasse === '' || strpos($nomeDaClasse, '\\') !== false) {
        return;
    }

    $arquivo = __DIR__ . '/../app/Controllers/' . $nomeDaClasse . '.php';
    if (is_file($arquivo)) {
        require_once $arquivo;
    }
});

function responderComErro404(): void
{
    http_response_code(404);
    echo '<h1>Erro 404</h1><p>Essa rota não foi encontrada.</p>';
}

$rota = $_GET['url'] ?? null;
if (!is_string($rota)) {
    $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $rota = is_string($caminho) ? $caminho : '';
}

$rota = trim(rawurldecode($rota), '/');
$partes = $rota === '' ? [] : explode('/', $rota);
$nomeInformado = array_shift($partes);
$metodo = array_shift($partes) ?? 'index';

if (!is_string($nomeInformado) || !preg_match('/^[a-zA-Z][a-zA-Z0-9_-]*$/', $nomeInformado)) {
    responderComErro404();
    exit;
}

if (!preg_match('/^[a-zA-Z][a-zA-Z0-9]*$/', $metodo)) {
    responderComErro404();
    exit;
}

$nomeControlador = ucfirst(strtolower($nomeInformado)) . 'Controller';
$nomeCompletoDaClasse = 'App\\Controllers\\' . $nomeControlador;

if (!class_exists($nomeCompletoDaClasse)) {
    responderComErro404();
    exit;
}

$controlador = new $nomeCompletoDaClasse();
if (!method_exists($controlador, $metodo)) {
    responderComErro404();
    exit;
}

$reflexao = new ReflectionMethod($controlador, $metodo);
$quantidadeDeArgumentos = count($partes);
$quantidadeObrigatoria = $reflexao->getNumberOfRequiredParameters();
$quantidadeMaxima = $reflexao->getNumberOfParameters();

if (
    !$reflexao->isPublic()
    || $reflexao->isStatic()
    || $reflexao->isConstructor()
    || $reflexao->isDestructor()
    || $quantidadeDeArgumentos < $quantidadeObrigatoria
    || (!$reflexao->isVariadic() && $quantidadeDeArgumentos > $quantidadeMaxima)
) {
    responderComErro404();
    exit;
}

$controlador->{$metodo}(...$partes);
