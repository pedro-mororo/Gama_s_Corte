<?php
include_once("conexao.php");
session_start();

$sql = "SELECT * FROM Servicos WHERE ativo = 1";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* =========================
   PÁGINA DE AGENDAMENTO
   ========================= */

        body:has(#form) {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
            background: linear-gradient(135deg, #000, #1a1919, #272525);
        }

        /* Caixa do formulário */

        #form {
            display: flex;
            flex-direction: column;
            align-items: center;
            box-sizing: border-box;
            width: 420px;
            max-width: 100%;
            padding: 45px 35px;
            background-color: #1a1919;
            border: 1px solid #d4af374d;
            border-radius: 15px;
            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.5),
                0 0 40px rgba(212, 175, 55, 0.06),
                inset 1px 1px 5px 1px #d4af375b;
        }

        /* Título */

        #form::before {
            content: "Agende seu horário";
            margin-bottom: 35px;
            color: #d4af37;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 3rem;
            font-weight: bold;
            text-align: center;
        }

        /* Campos */

        #form select,
        #form input[type="datetime-local"] {
            box-sizing: border-box;
            width: 100%;
            height: 45px;
            margin-bottom: 22px;
            padding: 10px 12px;
            background-color: #333;
            border: 1px solid #d4af3766;
            border-radius: 5px;
            color: #fff;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 1.5rem;
            outline: none;
            transition: 0.3s;
        }

        /* Opções do select */

        #form select option {
            background-color: #333;
            color: white;
        }

        /* Efeito ao selecionar os campos */

        #form select:focus,
        #form input[type="datetime-local"]:focus {
            border-color: #d4af37;
            box-shadow: 0 0 7px #d4af3766;
        }

        /* Cor do calendário */

        #form input[type="datetime-local"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(0.8);
        }

        /* Botão de agendamento */

        #form button {
            width: 100%;
            height: 45px;
            margin-top: 8px;
            background-color: #d4af37;
            border: 1px solid #d4af37;
            border-radius: 5px;
            color: black;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.8rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0.5px 0.5px 10px #d4af3766;
            transition: 0.3s;
        }

        #form button:hover {
            background-color: transparent;
            color: #d4af37;
            transform: translateY(-2px);
        }

        /* Mensagem de resposta */

        #resposta {
            width: 100%;
            margin-top: 20px;
            margin-bottom: 0;
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 1.5rem;
        }

        /* Responsividade */

        @media (max-width: 480px) {

            body:has(#form) {
                padding: 15px;
            }

            #form {
                width: 100%;
                padding: 35px 22px;
            }

            #form::before {
                font-size: 2.6rem;
            }

            #form select,
            #form input[type="datetime-local"] {
                font-size: 1.4rem;
            }
        }
    </style>
</head>

<body>
    <a href="index.php" class="btn-voltar-elegante">
        <span class="seta">&larr;</span> Voltar
    </a>
    <form id="form" method="post">

        <input type="hidden" name="id_user" value="<?php echo $_SESSION["usuario"]['id_usuario']; ?>">

        <select name="id_servico" id="servico-selecionado" required>
            <option value="">Selecione um serviço...</option>

            <?php foreach ($servicos as $servico): ?>

                <option value="<?php echo $servico["id_servico"] ?>">
                    <?php echo $servico["nome"] ?>
                </option>

            <?php endforeach ?>

        </select>

        <input type="datetime-local" id="data_inicio" name="data_inicio" required>

        <button type="submit">Agendar</button>

        <h1 id="resposta"></h1>
    </form>

</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function enviarWhats(servico, data, horario) {
        const nome = '<?php echo $_SESSION['usuario']['nome']; ?>';
        const telefone = '5511976365314';
        const texto = `Eae! me chamo ${nome}, gostaria de confirmar meu agendamento.\nO serviço é: ${servico}.\nPara dia: ${data} às ${horario}`;
        const msgFormatado = encodeURIComponent(texto);

        const url = `https://wa.me/${telefone}?text=${msgFormatado}`;
        console.log(url);
        window.open(url, '_blank');
    }

    $(document).ready(function () {

        $("#form").submit(function (e) {
            e.preventDefault(); // evita reload da página.
            // Aqui ele pega tudo que estava dentro do input no html.
            var dados = $(this).serialize();

            $.ajax({
                url: "agendar.php",
                type: "POST",
                data: dados,
                dataType: "json",
                // mensagem se a requisição foi um sucesso.
                success: function (response) {
                    console.log(response);
                    if (response.status === 'ok') {
                        console.log("Entrei no Sucesso")
                        $("#resposta").html("<p style='color:green'>" + response.mensagem + "</p>");
                        enviarWhats(response.servico_nome, response.data_formatada, response.hora_formatada);
                    } else {
                        console.log("Não tá entrando, cara.")
                        $("#resposta").html("<p style='color:red'>" + response.mensagem + "</p>");
                    }
                },
                error: function () {
                    // mensagem caso dê erro.
                    console.log("Deu erro")
                    $("#resposta").html("<p style='color:red'>Erro, tente novamente mais tarde.</p>");
                }
            });

        });

    });
</script>

</html>