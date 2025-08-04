<?php
include_once('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empresa      = $_POST['nome_empresa'] ?? '';
    $email        = $_POST['email'] ?? '';
    $telefone     = $_POST['telefone'] ?? '';
    $cnpj = preg_replace('/[^0-9]/', '', $_POST['cnpj']);
    $ramo         = $_POST['ramo_atuacao'] ?? '';
    $funcionarios = $_POST['quantidade_funcionarios'] ?? '';
    $natureza     = $_POST['natureza_juridica'] ?? '';
    $senha        = $_POST['senha'] ?? '';

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (
            nome_empresa, email, telefone, cnpj,
            ramo_atuacao, quantidade_funcionarios, natureza_juridica, senha
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $empresa,
            $email,
            $telefone,
            $cnpj,
            $ramo,
            $funcionarios,
            $natureza,
            $senha_hash
        ]);

        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Formulário | GN</title>
</head>

<body>
    <a href="home.php">Voltar</a>
    <div class="box">
        <form action="formulario.php" method="POST">
            <fieldset>
                <legend><b>Cadastro Empresarial</b></legend>
                <div class="form-row-group">
                    <div class="form-row">
                        <div class="form-group inputBox">
                            <input type="text" name="nome_empresa" id="nome_empresa" class="inputUser" required>
                            <label for="nome_empresa" class="labelInput">Nome da Empresa</label>
                        </div>
                        <div class="form-group">
                            <label for="ramo_atuacao">Ramo de Atuação:</label>
                            <select id="ramo_atuacao" name="ramo_atuacao" required>
                                <option value="">Selecione</option>
                                <option value="Beleza/Estética">Beleza/Estética</option>
                                <option value="Atacado/Varejo">Atacado/Varejo</option>
                                <option value="Higiene/Limpeza">Higiene/Limpeza</option>
                                <option value="Alimentação">Alimentação</option>
                                <option value="Outro">Outro</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group inputBox">
                            <input type="text" name="email" id="email" class="inputUser" required>
                            <label for="email" class="labelInput">Email Address</label>
                        </div>
                        <div class="form-group">
                            <label for="quantidade_funcionarios">Quantidade de Funcionários:</label>
                            <select id="quantidade_funcionarios" name="quantidade_funcionarios" required>
                                <option value="">Selecione</option>
                                <option value="1-5">1 a 5</option>
                                <option value="6-10">6 a 10</option>
                                <option value="11-20">11 a 20</option>
                                <option value="21-50">21 a 50</option>
                                <option value="51+">Mais de 50</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group inputBox">
                            <input type="tel" name="telefone" id="telefone" class="inputUser" required>
                            <label for="telefone" class="labelInput">Contato-Telefone</label>
                        </div>
                        <div class="form-group inputBox">
                            <input type="text" name="natureza_juridica" id="natureza_juridica" class="inputUser" required>
                            <label for="natureza_juridica" class="labelInput">Natureza Jurídica</label>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group inputBox">
                            <input type="text" name="cnpj" id="cnpj" class="inputUser" required>
                            <label for="cnpj" class="labelInput">CNPJ</label>
                        </div>
                        <div class="form-group inputBox">
                            <input type="password" name="senha" id="senha" class="inputUser" required>
                            <label for="senha" class="labelInput">Senha</label>
                        </div>
                    </div>
                </div>

                <input type="submit" name="submit" id="submit">
            </fieldset>
        </form>
    </div>
</body>

</html>