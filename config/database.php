<?php

declare(strict_types=1);

$arquivoEnv = __DIR__ . '/../.env';
$doArquivo = [];
if (is_file($arquivoEnv)) {
    foreach (file($arquivoEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linha) {
        $linha = trim($linha);
        if ($linha === '' || $linha[0] === '#' || !str_contains($linha, '=')) {
            continue;
        }
        [$chave, $valor] = explode('=', $linha, 2);
        $doArquivo[trim($chave)] = trim(trim($valor), "\"'");
    }
}

$env = static function (string $chave, string $padrao = '') use ($doArquivo): string {
    $valor = getenv($chave);
    if ($valor !== false && $valor !== '') {
        return $valor;
    }
    return $doArquivo[$chave] ?? $padrao;
};

$driver = $env('DB_DRIVER', 'mysql');

return [
    'driver' => $driver,
    'host' => $env('DB_HOST', '127.0.0.1'),
    'port' => $env('DB_PORT', $driver === 'pgsql' ? '5432' : '3306'),
    'name' => $env('DB_NAME', 'liac_demandas'),
    'user' => $env('DB_USER', 'liac_app'),
    'password' => $env('DB_PASSWORD', ''),
];
