<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylelogin.css">
    <link rel="stylesheet" href="css/imagem.css">
    <title>Tela de login</title>

</head>

<body>
    <nav class = 'nav-links'>
        <a href="home.php" class="nav-link">Inicio</a>
        <a href="formulario.php" class="nav-link">Cadastre-se</a>
    </nav>

    <div class = "loginContainer">
        <h1 class="login-top">Login</h1>
            <form action="testLogin.php" method="POST">

                <div class="inputLogin">
                    <i class="fas fa-user"></i>
                    <input type="text" name="acesso" id="acesso" placeholder="Quem está Acessando?">
                    
                    <i class="fas fa-building"></i>
                    <label for="cnpj">CNPJ</label>
                    <input type="number" name="CNPJ" id="cnpj" placeholder = "CNPJ" maxlength = 14>

                    <i class="fas fa-lock"></i>
                    <input type="password" name="senha" id="senha" placeholder="Senha">

                    <input class="inputSubmit" type="submit" name="submit" value="Login">
                </div>

                <!-- <div class="inputLinkinhos">
                    <a href="esqueceu.php" class = "forgot">Esqueceu a senha?</a><br><br>
                    <a href="formulario.php" class = "forgot">Ou cadastre-se</a>
                </div> -->

            </form>

            <?php
            session_start();
            if (!empty($_SESSION['erro_login'])) {
                echo "<p style='color: red; font-weight: bold;'>" . $_SESSION['erro_login'] . "</p>";
                unset($_SESSION['erro_login']);
            }
            ?>
            <div class="stripe"></div>
            <div class="stripe"></div>
            <div class="stripe"></div>
    </div>
  <style>
  </style>
</head>
</html>