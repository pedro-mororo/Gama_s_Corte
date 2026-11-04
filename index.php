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
                <a href="#servicos
                ">Serviços</a>
            </div>

            <div class="btn-main">
                <a id="btn-login" href="login.html"class="login">Login</a>
                <a id="btn-cadastro" href="cadastro.html" class="cadastro">Cadastro</a>
                <a href= <?php $pagina = $_SESSION["usuario"]["id_usuario"] != 0 ? "agendamento.php" : "login.html"; echo $pagina;?> 
                    class="agendar">
                    Agendar horário
                </a>
                <a href="paginaDeServicos.php" class="btn-servicos" id="btn-servicos">Editar Serviços</a>
                <a href="agenda.php" class="btn-servicos" id="btn-agenda">Agenda</a>
            </div>

            <div class="user" id="user"></div>
            <div class="user-menu">
                <div class="username" id="username">
                <?php echo $_SESSION["usuario"]["nome"]; ?>
            </div>

    <div class="dropdown" id="dropdown">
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
            Bem-vindo à Gama's Corte, a barbearia que combina estilo e cuidado pessoal. Estamos prontos para oferecer cortes de cabelo modernos, serviços de design de sobrancelhas entre outros serviços. Garantimos que cada visita seja uma experiência única. Agende seu horário e descubra o verdadeiro significado de estilo na Gama's Corte.
        </p>

        </div>

        <div class="bola"></div>

        </section>

        <a href="<?php $pagina = $_SESSION["usuario"]["id_usuario"] != 0 ? "agendamento.php" : "login.html"; echo $pagina;?>"
         class="mainbtn">Agendar horário
        </a>
    </main>

        <section id="servicos">
                <h2 class="titulo-servicos">Serviços</h2>
            <div class="servicos-box">
                <?php
                    $stmt = $pdo->prepare("SELECT * FROM Servicos WHERE ativo = 1 ORDER BY id_servico DESC");
                    $stmt->execute();
                    $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <?php foreach ($servicos as $servico): ?>
                    <div class="servios-visualizacao">
                        <strong><?php echo htmlspecialchars($servico["nome"]); ?></strong>
                        <p><?php echo htmlspecialchars($servico["descricao"]); ?></p>
                        <span>R$ <?php echo number_format($servico["preco"], 2, ",", "."); ?></span>
                        <p><?php echo htmlspecialchars($servico["duracao"]); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="sobreNos">
            <h1>
                Sobre Nós e Serviços
            </h1>

            <div class="center">
                <div class="card">
                    <div class="card-title">
                        Sobre Nós
                    </div>
                        <div class="card-content">
                             Nós da barbearia Gama's Corte, temos como objetivo proporcionar aos nossos clientes uma experiência única e satisfatória, oferecemos serviços de corte de cabelo, barba , garantindo que cada visita seja um momento de relaxamento e estilo. Nosso compromisso é com a excelência no atendimento e a satisfação total dos nossos clientes.
                        </div>

                    
                </div>

                <div class="card">
                    
                        <div class="card-title">
                            Serviços
                        </div>
                            <div class="card-content">
                                Na Gama's Corte, oferecemos uma variedade de serviços de barbearia para atender às suas necessidades. Nossos serviços incluem:<p>  Cortes de cabelo modernos e clássicos<br> Aparo de barba <br> Design de sobrancelhas <br> Alisante <br> Luzes
                            </div>
                    
                </div>

                <div class="card">         
                        <div class="card-title">
                            Endereço 
                        </div>
                            <div class="card-content">
                                Atualmente nosso endereço está localizado em:<p> Rua Luanda, 267 - Jardim Lina Cotia SP, 06716-659<p> Venha até nós e conheça nossos serviços, estamos ansiosos para recebê-lo em nossa barbearia.
                            </div>
                </div>
            </div>

        </section>

</body>
<script>
    const userStatus = <?php  echo json_encode($_SESSION["usuario"])?>;
    const adminBtn = document.getElementById("btn-servicos");
    const agendaBtn = document.getElementById("btn-agenda");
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
        agendaBtn.style.display = "block";
        //agendaBtn.style.display = "none";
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