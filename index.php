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

<body id="bodyIndex">
    <header id="header">
        <nav>
            <div class="logo">
                <img src="Imagens/logoGama.png">
            </div>

            <div class="btn">
                <a href="#inicio">Inicio</a>
                <a href="#sobreNos">Sobre nós</a>
                <a href="#servicos">Serviços</a>
            </div>

            <div class="btn-main">
                <a id="btn-login" href="login.html"class="login">Login</a>
                <a id="btn-cadastro" href="cadastro.html" class="cadastro">Cadastro</a>
                <a href= <?php $pagina = $_SESSION["usuario"]["id_usuario"] != 0 ? "agendamento.php" : "login.html"; echo $pagina;?> 
                    class="agendar">
                    Agendar horário
                </a>
                <a href="paginaDeServicos.php" class="btn-servicos" id="btn-servicos">Editar Serviços</a>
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

        <a href="<?php $pagina = $_SESSION["usuario"]["id_usuario"] != 0 ? "agendamento.php" : "login.html"; echo $pagina;?>"
         class="mainbtn">Agendar horário
        </a>
    </main>
        <section id="servicos">
            <?php 
                $sql = "SELECT * FROM Servicos";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();

                $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($servicos as $servico):
            ?>
                <?php if($servico["ativo"] == 1): ?>
                    <div class="servico">
                            <h2><?php echo $servico["nome"]; ?></h2><p>
                                <?php echo $servico["descricao"]; ?><p>
                                <?php echo number_format($servico["preco"], 2, ",", "."); ?><p>
                                <?php echo $servico["duracao"]; ?><p>
                    </div>
                <?php endif;?>
            <?php endforeach;?>
        </section>

        <section id="sobreNos">
            <h1>
                Sobre Nós
            </h1>

            <div class="center">
                <div class="card">
                    <div class="card-title">
                        Endereço
                    </div>
                        <div class="card-content">
                             Rua Luanda, 267 - Jardim Lina Cotia SP, 06716-659 
                        </div>

                    
                </div>

                <div class="card">
                    
                        <div class="card-title">
                            Info 2
                        </div>
                            <div class="card-content">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum reprehenderit nulla incidunt harum voluptas quasi delectus consectetur libero quae rem rerum, dignissimos amet alias ipsum? Vero adipisci cupiditate nam excepturi.
                            </div>
                    
                </div>

                <div class="card">         
                        <div class="card-title">
                            Info 3  
                        </div>
                            <div class="card-content">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Veritatis tempore ipsa laboriosam soluta atque voluptates reiciendis dolore minima? Incidunt repudiandae corporis soluta exercitationem expedita ex voluptatem natus pariatur praesentium? Perspiciatis?
                            </div>
                </div>
            </div>

        </section>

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

window.onload = function() {
    window.scrollTo(0, 0);
};

document.querySelector('a[href="#sobreNos"]').addEventListener("click", function(e) {
    e.preventDefault();

    document.querySelector("#sobreNos").scrollIntoView({
        behavior: "smooth"
    });

    history.replaceState(null, null, " ");
});

document.querySelector('a[href="#inicio"]').addEventListener("click", function(e) {
    e.preventDefault();

    document.querySelector("#inicio").scrollIntoView({
        behavior: "smooth"
    });

    history.replaceState(null, null, " ");
});

</script>
</html>