<?php

function conectarBanco(): PDO
{
    $arquivoConfig = __DIR__ . '/config.php';

    if (getenv('DB_HOST')) {
        // Nuvem (Render): lê as variáveis de ambiente
        $config = [
            'host'    => getenv('DB_HOST'),
            'porta'   => getenv('DB_PORT') ?: '3306',
            'banco'   => getenv('DB_NAME'),
            'usuario' => getenv('DB_USER'),
            'senha'   => getenv('DB_PASS'),
            'ssl_ca'  => getenv('DB_SSL_CA') ?: '',
        ];
    } elseif (file_exists($arquivoConfig)) {
        // Local (XAMPP): usa o config.php de sempre
        $config = require $arquivoConfig;
    } else {
        http_response_code(500);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Configuração do banco não encontrada.'
        ]);
        exit;
    }

    $dsn = "mysql:host={$config['host']};port={$config['porta']};dbname={$config['banco']};charset=utf8mb4";

    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    if (!empty($config['ssl_ca'])) {
        $opcoes[PDO::MYSQL_ATTR_SSL_CA] = $config['ssl_ca'];
    }

    try {
        return new PDO($dsn, $config['usuario'], $config['senha'], $opcoes);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Falha na conexão com o banco de dados.'
        ]);
        exit;
    }
}
