<?php
include_once('conexao.php');

$action = $_POST['action'] ?? "";
$idAgenda = $_POST['id_agenda'] ?? "";

function ValidarAcao($action, $idAgenda, $pdo) {
    if (empty($action) || empty($idAgenda)) {
        return ["status" => "erro", "mensagem" => "Dados insuficientes."];
    }

    if (!in_array($action, ['concluido', 'cancelado'])) {
        return ["status" => "erro", "mensagem" => "Ação não permitida."];
    }

    $sql = "SELECT * FROM Agenda WHERE id_agenda = ? LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$idAgenda]);
    $agendamento = $stmt->fetch(PDO::FETCH_ASSOC);

    if (empty($agendamento)) {
        return ["status" => "erro", "mensagem" => "Agendamento não encontrado."];
    }

    if ($agendamento['status'] === $action) {
        return ["status" => "erro", "mensagem" => "Este agendamento já possui este status."];
    }

    try {
        $sqlUpdate = "UPDATE Agenda SET status = ? WHERE id_agenda = ?";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([$action, $idAgenda]);

        $msgSucesso = $action === 'concluido' ? 'Corte finalizado com sucesso!' : 'Agendamento cancelado.';

        return [
            "status" => "ok",
            "mensagem" => $msgSucesso,
            "id_agenda" => $idAgenda,
            "acao_realizada" => $action
        ];

    } catch (PDOException $e) {
        return ["status" => "erro", "mensagem" => "Erro no banco: " . $e->getMessage()];
    }
}

$resultado = ValidarAcao($action, $idAgenda, $pdo);
echo json_encode($resultado);
?>