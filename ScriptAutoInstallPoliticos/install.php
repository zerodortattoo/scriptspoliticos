<?php
// install.php - Instalador do Script Político 2026

$message = '';
$msgType = '';
$installed = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitização básica
    $host = trim($_POST['host']);
    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);
    $dbname = trim($_POST['dbname']);
    $url = trim($_POST['url']); // Apenas para referência/botão, não salvo no db por enquanto

    if (empty($host) || empty($user) || empty($dbname)) {
        $message = "Por favor, preencha todos os campos obrigatórios.";
        $msgType = "danger";
    } else {
        try {
            // 1. Tentar Conexão com o Servidor (sem banco específico primeiro para poder criar)
            $dsnServer = "mysql:host=$host;charset=utf8mb4";
            $pdo = new PDO($dsnServer, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            // 2. Criar ou Selecionar o Banco de Dados
            // Usamos backticks para segurança no nome do banco
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$dbname`");

            // 3. Importar SQL (database.sql)
            if (file_exists('database.sql')) {
                $sqlContent = file_get_contents('database.sql');

                // Remover comandos fixos de criação de banco para respeitar o input do usuário
                $sqlContent = preg_replace('/CREATE DATABASE.*?;/s', '', $sqlContent);
                $sqlContent = preg_replace('/USE .*?;/', '', $sqlContent);

                // Executar queries
                $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, 1); // Permitir múltiplas queries
                $pdo->exec($sqlContent);
            } else {
                throw new Exception("Arquivo database.sql não encontrado na raiz.");
            }

            // 4. Reescrever includes/db.php
            $dbFileContent = "<?php
class Database {
    private static ?PDO \$pdo = null;

    private const HOST = '$host';
    private const DBNAME = '$dbname';
    private const USER = '$user';
    private const PASS = '$pass';

    private const OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    private function __construct() {}

    public static function getConnection(): PDO {
        if (self::\$pdo === null) {
            try {
                \$dsn = \"mysql:host=\" . self::HOST . \";dbname=\" . self::DBNAME . \";charset=utf8mb4\";
                self::\$pdo = new PDO(\$dsn, self::USER, self::PASS, self::OPTIONS);
            } catch (PDOException \$e) {
                // Em produção, evitar exibir detalhes sensíveis
                die(\"Erro de conexão com o banco de dados.\");
            }
        }
        return self::\$pdo;
    }
}
?>";

            if (file_put_contents('includes/db.php', $dbFileContent) === false) {
                throw new Exception("Não foi possível escrever em includes/db.php. Verifique as permissões.");
            }

            $message = "Instalação concluída com sucesso!";
            $msgType = "success";
            $installed = true;

        } catch (PDOException $e) {
            $message = "Erro de Banco de Dados: " . $e->getMessage();
            $msgType = "danger";
        } catch (Exception $e) {
            $message = "Erro: " . $e->getMessage();
            $msgType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador | Script Político 2026</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .install-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        .install-card h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 500;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: background 0.3s;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .warning-text {
            font-size: 0.9rem;
            color: #dc3545;
            text-align: center;
            margin-top: 1rem;
        }
    </style>
</head>

<body>

    <div class="install-card">
        <h2><i class="fas fa-tools"></i> Instalação do Sistema</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $msgType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($installed): ?>
            <a href="<?php echo htmlspecialchars($_POST['url'] ?? 'index.php'); ?>" class="btn btn-success">Ir para o
                Site</a>
            <p class="warning-text">⚠️ <strong>IMPORTANTE:</strong> Delete este arquivo (install.php) imediatamente por
                segurança.</p>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label>Host do Banco de Dados</label>
                    <input type="text" name="host" placeholder="localhost" value="localhost" required>
                </div>
                <div class="form-group">
                    <label>Usuário do Banco</label>
                    <input type="text" name="user" placeholder="root" required>
                </div>
                <div class="form-group">
                    <label>Senha do Banco</label>
                    <input type="password" name="pass" placeholder="Senha do banco (deixe vazio se não houver)">
                </div>
                <div class="form-group">
                    <label>Nome do Banco de Dados</label>
                    <input type="text" name="dbname" placeholder="script_politico_2026" required>
                </div>
                <div class="form-group">
                    <label>URL do Site (Onde o script foi instalado)</label>
                    <input type="url" name="url" placeholder="http://seusite.com"
                        value="http://<?php echo $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Instalar Agora</button>
            </form>
        <?php endif; ?>
    </div>

</body>

</html>