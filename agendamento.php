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
</head>
<body>

<form id="form"method="post">

    <input type="hidden" name="id_user" value="<?php echo $_SESSION["usuario"]['id_usuario']; ?>">

    <select name="id_servico" id="servico-selecionado" required>
        <option value="">Selecione um serviço...</option>

        <?php foreach($servicos as $servico):?>

                <option value="<?php echo $servico["id_servico"]?>">
                    <?php echo $servico["nome"]?>
                </option>

        <?php endforeach?>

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