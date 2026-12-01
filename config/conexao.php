<?php
/**
 * Conexão com o MySQL usando PDO.
 * Ajuste as constantes abaixo conforme o seu ambiente (XAMPP, Laragon, Docker...).
 */
const DB_HOST = '127.0.0.1';
const DB_NOME = 'nekoshinobi';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // erros viram exceções
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // fetch() devolve array associativo
            PDO::ATTR_EMULATE_PREPARES   => false,                   // prepared statements de verdade
        ]
    );
} catch (PDOException $ex) {
    http_response_code(500);
    error_log('Falha na conexão: ' . $ex->getMessage());
    exit('Não foi possível conectar ao banco de dados. Confira o arquivo config/conexao.php e se o script sql/schema.sql foi executado.');
}
