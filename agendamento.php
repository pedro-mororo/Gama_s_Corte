<?php
/* include_once("conexao.php");

// Busca os serviços ativos direto do banco de dados Gama
$sql_servicos = "SELECT id_servico, nome, preco, duracao FROM Servicos WHERE ativo = 1";
$resultado_servicos = $conexao->query($sql_servicos); */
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
    <div class="box">
    <h2>Agende seu Horário</h2>
    <form action="salvar.php" method="POST">
        <!-- ID do Usuário: Em um sistema real, viria da Session do usuário logado -->
        <!-- Exemplo temporário fixando o ID do Gustavo Gama (ID 1) -->
        <input type="hidden" name="id_user" value="1">

        <div class="form-group">
            <label>Seu Nome:</label>
            <!-- Adicionado o id="nome" para não quebrar a sua função do WhatsApp -->
            <input type="text" id="nome" name="nome" required>
        </div>

        <div class="form-group">
            <label>Escolha o Serviço:</label>
            <select name="id_servico" required>
                <option value="">Selecione um serviço...</option>
                <?php while($servico = $resultado_servicos->fetch_assoc()): ?>
                    <option value="<?php echo $servico['id_servico']; ?>">
                        <?php echo $servico['nome'] . " - R$ " . number_format($servico['preco'], 2, ',', '.'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Data e Horário de Início:</label>
            <!-- Mudado para datetime-local para capturar dia e hora juntos de forma nativa -->
            <input type="datetime-local" id="data_inicio" name="data_inicio" required>
        </div>

        <button type="submit">Confirmar Agendamento</button>
    </form>
</div>
</body>
<script>
    // Configura a data/hora mínima permitida para agora (evita agendar no passado)
    const agora = new Date();
    // Ajusta o fuso horário para o formato ISO local exigido pelo input datetime-local
    agora.setMinutes(agora.getMinutes() - agora.getTimezoneOffset());
    const dataMinima = agora.toISOString().slice(0, 16);
    document.getElementById('data_inicio').setAttribute('min', dataMinima);

    // Sua função existente do WhatsApp (caso decida usá-la no submit futuramente)
    function enviarWhats(event) {
        event.preventDefault();

        const nome = document.getElementById('nome').value;
        const telefone = '5511967945044';
        const texto = `Eae! me chamo ${nome}, gostaria de confirmar meu agendamento.`;
        const msgFormatado = encodeURIComponent(texto);

        const url = `https://wa.me/${telefone}?text=${msgFormatado}`;
        console.log(url);
        window.open(url, '_blank');
    }
</script>
</html>