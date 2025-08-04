<?php
session_start();
include_once('config.php');

if (isset($_POST['submit'])) {
    $acesso = trim($_POST['acesso']); // Nome da empresa
    $cnpj = preg_replace('/[^0-9]/', '', $_POST['cnpj']);
    $senha = $_POST['senha'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE REPLACE(cnpj, '.', '') = ?");
        $stmt->execute([$cnpj]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            if (strcasecmp($usuario['nome_empresa'], $acesso) !== 0) {
                $_SESSION['erro_login'] = 'Nome da empresa não confere.';
                header('Location: login.php');
                exit;
            }

            if (password_verify($senha, $usuario['senha'])) {
                $_SESSION['id'] = $usuario['id'];
                $_SESSION['nome_empresa'] = $usuario['nome_empresa'];
                $_SESSION['cnpj'] = $usuario['cnpj'];

                header('Location: sistema.php');
                exit;
            } else {
                $_SESSION['erro_login'] = 'Senha incorreta.';
                header('Location: login.php');
                exit;
            }
        } else {
            $_SESSION['erro_login'] = 'CNPJ não encontrado.';
            header('Location: login.php');
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['erro_login'] = 'Erro ao tentar fazer login.';
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
