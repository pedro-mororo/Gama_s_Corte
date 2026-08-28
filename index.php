<?php
session_start();

include_once("conexao.php");

if(!isset($_SESSION["usuario"])){
    $_SESSION["usuario"] = [
        "nome" => "Sem Login",
        "id_usuario" => 0,
        "admin" => 0
    ];
}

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
                <a href="#inicio">Inicio</a>
                <a href="#sobreNos">Sobre nós</a>
                <a>Serviços</a>
            </div>

            <div class="btn-main">
                <a href="login.html"class="login">Login</a>
                <a href="cadastro.html" class="cadastro">Cadastro</a>
                <a href= <?php $pagina = isset($_SESSION["usuario"]) ? "agendamento.php" : "login.php"; echo $pagina;?> 
                    class="agendar">
                    Agendar horário
                </a>
                <!-- Coloca um botão aqui com id="btn-servicos" Ass: Pedro de Matos.-->
            </div>

            <a class="user"></a> <div class="username"><?php echo $_SESSION["nome"]?></div>


        </nav>
    </header>

    <main>
        <section id="inicio">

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

        </section>

        <a href="agendamento.php" class="mainbtn">Agendar horário</a>

        <p id="sobreNos">
            Lorem ipsum dolor, sit amet consectetur
            adipisicing elit. Hic doloribus, at adipisci
            necessitatibus non assumenda earum quia voluptatem
            molestiae et natus totam alias nemo porro labore saepe vero esse illo?
        </p>


    </main>
</body>
<script>
    const userStatus = Number(<?php echo $_SESSION["admin"]?>);
    const adminBtn = document.getElementById("btn-servicos")

    if(userStatus == 1){
        // Botão visível
        // adminBtn.style.display = "block";
    }
</script>
</html>