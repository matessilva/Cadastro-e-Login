<?php 
require_once "classe/conexao.php";

if (!isset($_SESSION)) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome  = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Gera hash seguro da senha
    $hashSenha = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("
            INSERT INTO usuario (nome, email, senha) 
            VALUES (:nome, :email, :senha)
        ");
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':senha', $hashSenha, PDO::PARAM_STR);

        if ($stmt->execute()) {
            echo "Cadastro realizado com sucesso!";
        } else {
            echo "Erro ao cadastrar.";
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
        <p><input value="" name="nome" type="text"></p>
        <p> <input value="" name="email" placeholder="E-mail" type="text"></p>
        <p><input value="" name="senha" type="password"></p>
        <p><a href="">Esqueceu sua senha</a></p>
        <p><input type="submit" value="Entrar"></p>
    </form>
</body>

</html>