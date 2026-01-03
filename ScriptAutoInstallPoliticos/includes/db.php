<?php
// includes/db.php - Conexão PDO Singleton

class Database {
    private static ?PDO $pdo = null;

    // Configurações de conexão (Idealmente viriam de um arquivo .env, mas mantendo simples conforme regras)
    private const HOST = 'localhost';
    private const DBNAME = 'script_politico';
    private const USER = 'root';
    private const PASS = '';

    private const OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // Construtor privado para impedir instância direta
    private function __construct() {}

    // Método único para obter a conexão
    public static function getConnection(): PDO {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::HOST . ";dbname=" . self::DBNAME . ";charset=utf8mb4";
                self::$pdo = new PDO($dsn, self::USER, self::PASS, self::OPTIONS);
            } catch (PDOException $e) {
                // Em produção, logar o erro e mostrar mensagem genérica
                die("Erro de conexão: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>
