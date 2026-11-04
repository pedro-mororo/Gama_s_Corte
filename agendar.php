<?php 
    include_once("conexao.php");

    $idUser = $_POST['id_user'] ?? "";
    $idServico = $_POST['id_servico'] ?? "";
    $dataInicioRaw = $_POST['data_inicio'] ?? "";

    date_default_timezone_set('America/Sao_Paulo');
    $dataHoraAtual = new DateTime();

    function ValidarAgendamento($idUser, $idServico, $dataInicioRaw, $dataHoraAtual, $pdo){
        
        if (empty($idUser) || empty($idServico) || empty($dataInicioRaw)) {
            return ["status" => "erro", "mensagem" => "Todos os campos são obrigatórios."];
        }

        try {
            $dataInicio = new DateTime($dataInicioRaw);
        } catch (Exception $e) {
            return ["status" => "erro", "mensagem" => "Formato de data e hora inválido."];
        }

        if ($dataInicio < $dataHoraAtual) {
            return ["status" => "erro", "mensagem" => "A data de início não pode ser no passado!"];
        }

        $sqlServico = "SELECT * FROM Servicos WHERE id_servico = ? LIMIT 1";
        $stmtServico = $pdo->prepare($sqlServico);
        $stmtServico->execute([$idServico]);
        $servico = $stmtServico->fetch(PDO::FETCH_ASSOC);

        if (!$servico) {
            return ["status" => "erro", "mensagem" => "Serviço não encontrado."];
        }

        $dataFim = clone $dataInicio;
        $duracao = explode(':', $servico['duracao']); 
        
        $horas = (int)$duracao[0];
        $minutos = (int)$duracao[1];
        
        $dataFim->modify("+{$horas} hours +{$minutos} minutes");

        $sqlConflito = "SELECT COUNT(*) FROM Agenda WHERE (data_inicio < ? AND data_fim > ?) AND status = 'pendente'";
        
        $stmtConflito = $pdo->prepare($sqlConflito);
        $stmtConflito->execute([
            $dataFim->format('Y-m-d H:i:s'), 
            $dataInicio->format('Y-m-d H:i:s')
        ]);
        
        if ($stmtConflito->fetchColumn() > 0) {
            return ["status" => "erro", "mensagem" => "Este horário já está ocupado por outro agendamento."];
        }

        try {
            $sqlInsert = "INSERT INTO Agenda (id_user, id_servico, data_inicio, data_fim, status) VALUES (?, ?, ?, ?, ?)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->execute([
                $idUser,
                $idServico,
                $dataInicio->format('Y-m-d H:i:s'),
                $dataFim->format('Y-m-d H:i:s'),
                "pendente"
            ]);

             return [
                "status" => "ok", 
                "mensagem" => "Agendamento reservado! Abrindo o WhatsApp...", 
                "servico_nome" => $servico['nome'],
                "data_formatada" => $dataInicio->format('d/m/Y'),
                "hora_formatada" => $dataInicio->format('H:i')
            ];

        } catch (PDOException $e) {
            return ["status" => "erro", "mensagem" => "Erro ao salvar no banco de dados: " . $e->getMessage()];
        }
    }

    $dados = ValidarAgendamento($idUser, $idServico, $dataInicioRaw, $dataHoraAtual, $pdo);

    echo json_encode($dados);
?>
