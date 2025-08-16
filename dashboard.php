<?php
// Verifica se o usuário está logado
session_start();

// Impede cache para evitar problemas no redirecionamento
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>CRM - Área Restrita</title>
</head>
<body>
    <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h1>
    <p>Você está logado no sistema CRM.</p>
    
    <form method="POST" action="logout.php">
        <button type="submit">Sair</button>
    </form>
</body>
</html>