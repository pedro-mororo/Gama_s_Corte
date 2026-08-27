<?php
session_start();

include_once("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gama's Corte</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header id="header">
        <nav>
            <div class="logo">
                GAMA'S CORTE
            </div>

            <div class="btn">
                <a href="#">Inicio</a>
                <a>Sobre nós</a>
                <a>Serviços</a>
            </div>

            <div class="btn-main">
                <a href="login.html"class="login">Login</a>
                <a href="cadastro.html" class="cadastro">Cadastro</a>
                <a href="agendamento.php" class="agendar">Agendar horário</a>
            </div>

            <a class="user"></a> <div class="username">USERNAME</div>


        </nav>
    </header>

    <main>
        <div class="content">
            <h1>Seu Estilo.<br>
            <span>Gama's Corte</span>
        </h1>

        <p class="descricao">
            Lorem ipsum dolor, sit amet consectetur
            adipisicing elit. Hic doloribus, at adipisci
            necessitatibus non assumenda earum quia voluptatem
            molestiae et natus totam alias nemo porro labore saepe vero esse illo?
        </p>

        </div>

        <a href="agendamento.php" class="mainbtn">Agendar horário</a>


    </main>
</body>
</html>