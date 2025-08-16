<?php 
require_once "classe/conexao.php";

if (!isset($_SESSION)) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Validação básica de entrada
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("E-mail inválido.");
    }
    if (empty($senha)) {
        die("A senha não pode estar vazia.");
    }

    try {
        // Busca o usuário pelo e-mail
        $stmt = $pdo->prepare("SELECT codigo, nome, senha FROM usuario WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
    // Login bem-sucedido
    $_SESSION['usuario_id'] = $usuario['codigo'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header("Location: dashboard.php");
    exit;
} else {
    echo "E-mail ou senha incorretos.";
}

    } catch (PDOException $e) {
        echo "Erro no banco de dados: " . $e->getMessage();
    }
}

?>

<html>
    <head>
        <meta charset="utf-8">
    </head>
<body>
    
    <form method="POST" action="">
       <p> <input value="" name="email" placeholder="E-mail" type="text"></p>
        <p><input value="" name="senha" type="password"></p>
        <p><a href="">Esqueceu sua senha</a></p>
        <p><input type="submit" value="Entrar"></p>
    </form>
</body>

</html>