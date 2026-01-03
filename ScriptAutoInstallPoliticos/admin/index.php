<?php
require_once '../includes/auth_check.php';
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Dashboard</title>
    <!-- Adicione CSS admin aqui -->
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            min-height: 100vh;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            padding: 1rem;
        }

        .sidebar a {
            display: block;
            color: #adb5bd;
            padding: 10px;
            text-decoration: none;
        }

        .sidebar a:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .content {
            flex: 1;
            padding: 2rem;
            background: #f8f9fa;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h3>Admin 2026</h3>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="noticias.php">Notícias</a>
            <a href="candidato.php">Candidato</a>
            <a href="config.php">Configurações</a>
            <a href="logout.php" style="color: #ff6b6b; margin-top: 2rem;">Sair</a>
        </nav>
    </div>
    <div class="content">
        <header>
            <h1>Visão Geral</h1>
            <span>Olá,
                <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
            </span>
        </header>

        <div class="card">
            <h2>Bem-vindo ao Script Político 2026</h2>
            <p>Utilize o menu lateral para gerenciar o conteúdo do site.</p>
        </div>
    </div>
</body>

</html>