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
                <a id="btn-login" href="login.html"class="login">Login</a>
                <a id="btn-cadastro" href="cadastro.html" class="cadastro">Cadastro</a>
                <a href= <?php $pagina = $_SESSION["usuario"]["id_usuario"] != 0 ? "agendamento.php" : "login.html"; echo $pagina;?> 
                    class="agendar">
                    Agendar horário
                </a>
                <a href="paginaDeServicos.php" class="btn-servicos" id="btn-servicos">Editar Serviços</a>
                <!-- Coloca um botão aqui com id="btn-servicos" Ass: Pedro de Matos.-->
            </div>

            <div class="user" id="user"></div>
            <div class="user-menu">
                <div class="username" id="username">
                <?php echo $_SESSION["usuario"]["nome"]; ?>
            </div>

    <div class="dropdown" id="dropdown">
        <a href="perfil.php">Perfil</a>
        <a href="logout.php">Sair</a>
    </div>
</div>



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
    const userStatus = <?php  echo json_encode($_SESSION["usuario"])?>;
    const adminBtn = document.getElementById("btn-servicos");
    const loginBtn = document.getElementById("btn-login");
    const cadastroBtn = document.getElementById("btn-cadastro");
    const user = document.getElementById("user");
    const dropdown = document.getElementById("dropdown");


    console.log(userStatus.admin);
    console.log(userStatus.nome);
    console.log(userStatus.id_usuario);

    if(userStatus.id_usuario == "0"){
        loginBtn.style.display = "block";
        cadastroBtn.style.display = "block";

    }

    if(userStatus.admin == "1"){
        // Botão visível
        adminBtn.style.display = "block";
    }

user.addEventListener("click", function() {
    dropdown.classList.toggle("show");
});

</script>
</html>