<?php
include_once('conexao.php');

date_default_timezone_set('America/Sao_Paulo');

$hoje = new DateTime();
$dataFormatada = $hoje->format('Y-m-d');


$sql = "SELECT agenda.id_agenda, agenda.status, agenda.data_inicio, user.nome AS cliente_nome, servico.nome AS servico_nome
        FROM Agenda agenda
        INNER JOIN Users user ON agenda.id_user = user.id_user
        INNER JOIN Servicos servico ON agenda.id_servico = servico.id_servico
        WHERE DATE(agenda.data_inicio) = ? AND agenda.status = 'pendente'
        ORDER BY agenda.data_inicio ASC
        ";

$stmt = $pdo->prepare($sql);
$stmt->execute([$dataFormatada]);
$agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .btn-concluir {
            background-color: #2ecc71;
            color: #fff;
        }

        .btn-concluir:hover {
            background-color: #27ae60;
        }

        .btn-cancelar {
            background-color: #8b2525;
            color: #fff;
        }

        .btn-cancelar:hover {
            background-color: #da2c2c;
        }
    </style>
</head>

<body id="bodyServico">
    <a href="index.php" class="btn-voltar-elegante">
        <span class="seta">&larr;</span> Voltar
    </a>
    <div class="content-box-s">
        <div class="box-s">
            <h1>Agenda</h1>
        </div>

        <div class="servicos-box">
            <?php if (empty($agendamentos)): ?>
                <p>Nenhum agendamento encontrado</p>
            <?php else: ?>
                <?php
                $agendamentos = array_reverse($agendamentos);

                foreach ($agendamentos as $a):
                    $dataDoBancoFormatada = new DateTime($a['data_inicio']);
                    ?>
                    <div class="servios-visualizacao" id="agendamento-<?php echo $a['id_agenda']; ?>">
                        <strong><?php echo htmlspecialchars($a['cliente_nome']) . " | " . $dataDoBancoFormatada->format('d/m/Y H:i'); ?></strong>
                        <span><?php echo htmlspecialchars($a['servico_nome']); ?></span>
                        <span><?php echo htmlspecialchars($a['status']); ?></span>

                        <div class="botoes-acoes">
                            <form class="form-agenda" method="POST">
                                <input type="hidden" name="id_agenda" value="<?php echo $a['id_agenda']; ?>">
                                <input type="hidden" name="action" value="concluido">
                                <button type="submit" class="btn-concluir">Concluir</button>
                            </form>

                            <form class="form-agenda form-cancelar" method="POST">
                                <input type="hidden" name="id_agenda" value="<?php echo $a['id_agenda']; ?>">
                                <input type="hidden" name="action" value="cancelado">
                                <button type="submit" class="btn-cancelar">Cancelar</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <h1 id="resposta"></h1>
    </div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {

        $(".form-agenda").submit(function (e) {
            e.preventDefault();
            var $form = $(this);
            var dados = $form.serialize();

            if ($form.hasClass('form-cancelar')) {
                if (!confirm('Deseja mesmo cancelar este agendamento?')) {
                    return false;
                }
            }

            $.ajax({
                url: "processaAgenda.php",
                type: "POST",
                data: dados,
                dataType: "json",
                success: function (response) {
                    console.log(response);

                    if (response.status === 'ok') {
                        $("#resposta").html("<p style='color:green'>" + response.mensagem + "</p>");

                        $("#agendamento-" + response.id_agenda).fadeOut(400, function () {
                            $(this).remove();
                        });
                    } else {
                        $("#resposta").html("<p style='color:red'>" + response.mensagem + "</p>");
                    }
                },
                error: function (xhr, status, error) {
                    console.log("Erro no Ajax:", error);
                    $("#resposta").html("<p style='color:red'>Erro ao processar, tente novamente.</p>");
                }
            });
        });

    });
</script>

</html>